<?php

namespace App\Services;

use App\Enums\RegistrationOutcome;
use App\Enums\RegistrationStatus;
use App\Exceptions\RegistrationClosedException;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Регистрация участников с проверкой лимита мест.
 * Если мест нет — участник ставится в лист ожидания.
 */
class RegistrationService
{
    public function __construct(private readonly WaitlistService $waitlist) {}

    /**
     * @param  array{track_id?: int|null, company?: string|null}  $data
     */
    public function register(Event $event, User $user, array $data = [], bool $force = false): RegistrationOutcome
    {
        if (! $force && ! $event->acceptsRegistrations()) {
            throw RegistrationClosedException::for();
        }

        return DB::transaction(function () use ($event, $user, $data, $force) {
            // Блокируем строку мероприятия, чтобы два запроса не заняли одно место
            $event = Event::query()->whereKey($event->getKey())->lockForUpdate()->firstOrFail();

            $registration = Registration::query()
                ->where('event_id', $event->getKey())
                ->where('user_id', $user->getKey())
                ->first();

            if ($registration?->isActive()) {
                return RegistrationOutcome::AlreadyRegistered;
            }

            if (! $force && $event->seatsLeft() <= 0) {
                $entry = $this->waitlist->findWaiting($event, $user);

                if ($entry) {
                    return RegistrationOutcome::AlreadyWaitlisted;
                }

                $this->waitlist->join($event, $user, $data);

                return RegistrationOutcome::Waitlisted;
            }

            $attributes = [
                'status' => RegistrationStatus::Registered,
                'cancelled_at' => null,
                'track_id' => $data['track_id'] ?? null,
                'company' => $data['company'] ?? null,
            ];

            if ($registration) {
                $registration->update($attributes);
            } else {
                Registration::query()->create($attributes + [
                    'event_id' => $event->getKey(),
                    'user_id' => $user->getKey(),
                ]);
            }

            // Если человек стоял в очереди — убираем его оттуда
            $this->waitlist->leaveIfWaiting($event, $user);

            return RegistrationOutcome::Registered;
        });
    }

    /**
     * Отмена регистрации. Освободившееся место автоматически получит
     * первый из листа ожидания (RegistrationObserver → SeatReleased → PromoteFromWaitlist).
     */
    public function cancel(Registration $registration): void
    {
        if (! $registration->isActive()) {
            return;
        }

        $registration->update([
            'status' => RegistrationStatus::Cancelled,
            'cancelled_at' => now(),
        ]);
    }

    public function markAttended(Registration $registration, bool $attended = true): void
    {
        $registration->update(['attended_at' => $attended ? now() : null]);
    }
}
