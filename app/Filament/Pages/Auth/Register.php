<?php

namespace App\Filament\Pages\Auth;

use App\Enums\UserRole;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Auth\Register as BaseRegister;
use Illuminate\Database\Eloquent\Model;

/**
 * Регистрация в админ-панели. Чтобы никто не мог стать администратором
 * самостоятельно, требуется код приглашения из .env:
 *  DEVMEETUP_ADMIN_INVITE_CODE   → роль «Администратор»
 *  DEVMEETUP_SPEAKER_INVITE_CODE → роль «Спикер»
 */
class Register extends BaseRegister
{
    public function form(Form $form): Form
    {
        return $form->schema([
            $this->getNameFormComponent()->label('Имя и фамилия'),
            $this->getEmailFormComponent(),
            $this->getPasswordFormComponent(),
            $this->getPasswordConfirmationFormComponent(),
            TextInput::make('invite_code')
                ->label('Код приглашения')
                ->helperText('Код выдаёт организатор. Он определяет роль: администратор или спикер.')
                ->password()
                ->revealable()
                ->required()
                ->rule(fn () => function (string $attribute, mixed $value, \Closure $fail) {
                    if (! UserRole::fromInviteCode((string) $value)) {
                        $fail('Неверный код приглашения.');
                    }
                }),
        ]);
    }

    protected function handleRegistration(array $data): Model
    {
        $role = UserRole::fromInviteCode($data['invite_code'] ?? null) ?? UserRole::Participant;
        unset($data['invite_code']);

        $user = $this->getUserModel()::make($data);
        $user->role = $role;
        $user->save();

        return $user;
    }
}
