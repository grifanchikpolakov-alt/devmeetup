<?php

namespace App\Observers;

use App\Events\SeatReleased;
use App\Models\Event;
use Illuminate\Support\Facades\DB;

class EventObserver
{
    /** Вместимость увеличили или открыли регистрацию — пробуем заполнить места из очереди */
    public function updated(Event $event): void
    {
        $capacityGrew = $event->wasChanged('capacity') && $event->capacity > (int) $event->getOriginal('capacity');
        $reopened = $event->wasChanged('registration_open') && $event->registration_open;

        if ($capacityGrew || $reopened) {
            DB::afterCommit(fn () => SeatReleased::dispatch($event));
        }
    }
}
