<?php

namespace App\Livewire\Auth;

use App\Enums\UserRole;
use App\Http\Requests\Auth\RegisterUserRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

/**
 * Регистрация участника на публичном сайте.
 * Администраторы и спикеры регистрируются в Filament (/admin/register) по коду приглашения.
 */
class Register extends Component
{
    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public bool $consent = false;

    public function register(): void
    {
        $this->email = mb_strtolower(trim($this->email));

        $request = new RegisterUserRequest;
        $data = $this->validate($request->rules(), $request->messages(), $request->attributes());

        $user = new User([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);
        // роль задаётся явно, а не из пользовательского ввода
        $user->role = UserRole::Participant;
        $user->save();

        event(new Registered($user));

        Auth::login($user);
        session()->regenerate();

        $this->redirectIntended(route('account'), navigate: false);
    }

    public function render(): View
    {
        return view('livewire.auth.register');
    }
}
