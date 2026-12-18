<?php

namespace App\Livewire\Auth;

use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Login extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    public function login(): void
    {
        $request = new LoginRequest;
        $this->validate($request->rules(), [], $request->attributes());

        $key = Str::lower($this->email).'|'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'email' => 'Слишком много попыток. Повторите через '.RateLimiter::availableIn($key).' сек.',
            ]);
        }

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($key);

            throw ValidationException::withMessages([
                'email' => 'Неверный email или пароль.',
            ]);
        }

        RateLimiter::clear($key);
        session()->regenerate();

        // администратор и спикер по умолчанию попадают в панель, участник — в личный кабинет
        $home = Auth::user()->canAccessPanel(\Filament\Facades\Filament::getPanel('admin'))
            ? url('/admin')
            : route('account');

        $this->redirectIntended($home, navigate: false);
    }

    public function render(): View
    {
        return view('livewire.auth.login');
    }
}
