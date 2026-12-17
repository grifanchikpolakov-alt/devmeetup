<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class UserPolicy extends AdminOnlyPolicy
{
    /** Администратор не может удалить сам себя */
    public function delete(User $user, Model $model): bool
    {
        return $user->isAdmin() && $user->isNot($model);
    }

    public function forceDelete(User $user, Model $model): bool
    {
        return $this->delete($user, $model);
    }
}
