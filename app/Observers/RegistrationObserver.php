<?php

namespace App\Observers;

use App\Enums\RegistrationStatus;
use App\Events\SeatReleased;
use App\Models\Registration;
use Illuminate\Support\Facades\DB;

/**
 * Ловит освобождение места: отмену или удаление активной регистрации.
 * Событие отправляется после коммита транзакции, чтобы лист ожидания
 * видел уже сохранённое состояние.
 */
class RegistrationObserver
{
    public function updated(Registration $registration): void
    {
        if (! $registration->wasChanged('status')) {
            return;
        }

        $was = $registration->getOriginal('status');

        if ($was === RegistrationStatus::Registered && ! $registration->isActive()) {
            $this->release($registration);
        }
    }

    public function deleted(Registration $registration): void
    {
        if ($registration->isActive()) {
            $this->release($registration);
        }
    }

    private function release(Registration $registration): void
    {
        $event = $registration->event()->first();

        if ($event) {
            DB::afterCommit(fn () => SeatReleased::dispatch($event));
        }
    }
}
