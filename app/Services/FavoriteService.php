<?php

namespace App\Services;

use App\Models\Talk;
use App\Models\User;

class FavoriteService
{
    /**
     * Переключает доклад в избранном. Возвращает новое состояние.
     */
    public function toggle(User $user, Talk $talk): bool
    {
        $result = $user->favoriteTalks()->toggle([$talk->getKey()]);

        return in_array($talk->getKey(), $result['attached'], false);
    }
}
