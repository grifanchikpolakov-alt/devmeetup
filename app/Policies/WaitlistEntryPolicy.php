<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WaitlistEntry;

class WaitlistEntryPolicy extends AdminOnlyPolicy
{
    /** Участник может покинуть свою очередь */
    public function leave(User $user, WaitlistEntry $entry): bool
    {
        return $user->isAdmin() || $entry->user_id === $user->getKey();
    }
}
