<?php

namespace App\Policies;

use App\Models\Talk;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Администратор управляет всеми докладами.
 * Спикер видит и редактирует только свои доклады.
 */
class TalkPolicy extends AdminOnlyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isSpeaker();
    }

    public function view(User $user, Model $talk): bool
    {
        return $this->owns($user, $talk);
    }

    public function update(User $user, Model $talk): bool
    {
        return $this->owns($user, $talk);
    }

    private function owns(User $user, Model $talk): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isSpeaker() && $talk instanceof Talk && $talk->isPresentedBy($user);
    }
}
