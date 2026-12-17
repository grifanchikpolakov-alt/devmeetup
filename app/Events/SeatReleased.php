<?php

namespace App\Events;

use App\Models\Event;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * На мероприятии освободилось место (отмена/удаление регистрации
 * или увеличение вместимости).
 */
class SeatReleased
{
    use Dispatchable, SerializesModels;

    public function __construct(public Event $event) {}
}
