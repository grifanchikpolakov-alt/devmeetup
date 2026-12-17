<?php

namespace App\Enums;

enum RegistrationOutcome: string
{
    case Registered = 'registered';
    case Waitlisted = 'waitlisted';
    case AlreadyRegistered = 'already_registered';
    case AlreadyWaitlisted = 'already_waitlisted';

    public function message(): string
    {
        return match ($this) {
            self::Registered => 'Вы зарегистрированы! Билет уже в личном кабинете.',
            self::Waitlisted => 'Мест не осталось — вы в листе ожидания. Как только место освободится, мы зарегистрируем вас автоматически.',
            self::AlreadyRegistered => 'Вы уже зарегистрированы на этот митап.',
            self::AlreadyWaitlisted => 'Вы уже в листе ожидания на этот митап.',
        };
    }
}
