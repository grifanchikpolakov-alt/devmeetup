<?php

namespace App\Policies;

use App\Models\Registration;
use App\Models\User;

class RegistrationPolicy extends AdminOnlyPolicy
{
    /** Участник может отменить свою регистрацию, админ — любую */
    public function cancel(User $user, Registration $registration): bool
    {
        return $user->isAdmin() || $registration->user_id === $user->getKey();
    }

    /** Отметка посещения — только администратор */
    public function markAttendance(User $user, Registration $registration): bool
    {
        return $user->isAdmin();
    }
}
