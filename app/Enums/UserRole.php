<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Speaker = 'speaker';
    case Participant = 'participant';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Администратор',
            self::Speaker => 'Спикер',
            self::Participant => 'Участник',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Admin => 'danger',
            self::Speaker => 'warning',
            self::Participant => 'gray',
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $r) => [$r->value => $r->label()])->all();
    }

    /**
     * Роль по коду приглашения для регистрации в админ-панели.
     */
    public static function fromInviteCode(?string $code): ?self
    {
        if (blank($code)) {
            return null;
        }

        foreach (['admin' => self::Admin, 'speaker' => self::Speaker] as $key => $role) {
            $expected = config("devmeetup.invite_codes.{$key}");

            if (filled($expected) && hash_equals((string) $expected, (string) $code)) {
                return $role;
            }
        }

        return null;
    }
}
