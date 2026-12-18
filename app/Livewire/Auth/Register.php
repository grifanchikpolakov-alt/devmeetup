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
 * Администраторы и спикеры регистрируются здесь же, указав код приглашения.
 */
class Register extends Component
{
    public string $name = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public bool $consent = false;

    /** Необязательный код приглашения: даёт роль администратора или спикера. */
    public string $invite_code = '';

    public function register(): void
    {
        $this->email = mb_strtolower(trim($this->email));

        $request = new RegisterUserRequest;
        $rules = $request->rules() + [
            'invite_code' => ['nullable', 'string', function (string $attribute, mixed $value, \Closure $fail) {
                if (filled($value) && ! UserRole::fromInviteCode((string) $value)) {
                    $fail('Неверный код приглашения.');
                }
            }],
        ];
        $data = $this->validate($rules, $request->messages(), $request->attributes() + ['invite_code' => 'код приглашения']);

        $user = new User([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);
        // роль задаётся явно: участник, либо роль по коду приглашения от организатора
        $user->role = UserRole::fromInviteCode($data['invite_code'] ?? null) ?? UserRole::Participant;
        $user->save();

        event(new Registered($user));

        Auth::login($user);
        session()->regenerate();

        $this->redirectIntended(
            $user->role === UserRole::Participant ? route('account') : url('/admin'),
            navigate: false,
        );
    }

    public function render(): View
    {
        return view('livewire.auth.register');
    }
}
