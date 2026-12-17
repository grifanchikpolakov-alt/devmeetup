<?php

namespace App\Listeners;

use App\Events\SeatReleased;
use App\Services\WaitlistService;

/**
 * Переводит первого из листа ожидания в зарегистрированные.
 *
 * Выполняется синхронно, чтобы участник сразу увидел результат.
 * Для высокой нагрузки можно добавить `implements ShouldQueue` —
 * логика идемпотентна и защищена блокировкой в WaitlistService.
 * Подключается через автообнаружение событий Laravel (app/Listeners).
 */
class PromoteFromWaitlist
{
    public function __construct(private readonly WaitlistService $waitlist) {}

    public function handle(SeatReleased $event): void
    {
        $this->waitlist->fillFreeSeats($event->event);
    }
}
