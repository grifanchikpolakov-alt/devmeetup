<?php

use App\Models\Event;
use App\Services\WaitlistService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
| Страховочная синхронизация листа ожидания: основной механизм — observer +
| событие SeatReleased, но если место освободилось «мимо» Eloquent (ручной SQL),
| команда переведёт ожидающих в зарегистрированные.
*/
Artisan::command('waitlist:sync', function (WaitlistService $waitlist) {
    $total = 0;

    Event::query()->upcoming()->each(function (Event $event) use ($waitlist, &$total) {
        $total += $waitlist->fillFreeSeats($event);
    });

    $this->info("Переведено из листа ожидания: {$total}");
})->purpose('Перевести участников из листа ожидания на освободившиеся места');

Schedule::command('waitlist:sync')->everyFiveMinutes()->withoutOverlapping();
