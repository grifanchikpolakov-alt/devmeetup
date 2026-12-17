<?php

namespace App\Exceptions;

use RuntimeException;

class RegistrationClosedException extends RuntimeException
{
    public static function for(string $reason = 'Регистрация на это мероприятие закрыта.'): self
    {
        return new self($reason);
    }
}
