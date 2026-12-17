<?php

namespace App\Services;

use App\Enums\RegistrationStatus;
use App\Enums\WaitlistStatus;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use App\Models\WaitlistEntry;
use App\Notifications\WaitlistPromotedNotification;
use Illuminate\Support\Facades\DB;

/**
 * Лист ожидания: постановка в очередь, выход из неё и автоматический
 * перевод первых в очереди в зарегистрированные при появлении мест.
 */
class WaitlistService
{
    /**
     * @param  array{track_id?: int|null, company?: string|null}  $data
     */
    public function join(Event $event, User $user, array $data = []): WaitlistEntry
    {
        $entry = WaitlistEntry::query()->firstOrNew([
            'event_id' => $event->getKey(),
            'user_id' => $user->getKey(),
        ]);

        if ($entry->exists && $entry->isWaiting()) {
            return $entry;
        }

        $entry->fill([
            'status' => WaitlistStatus::Waiting,
            'track_id' => $data['track_id'] ?? null,
            'company' => $data['company'] ?? null,
            'queued_at' => now(),
            'promoted_at' => null,
        ])->save();

        return $entry;
    }

    public function findWaiting(Event $event, User $user): ?WaitlistEntry
    {
        return WaitlistEntry::query()
            ->where('event_id', $event->getKey())
            ->where('user_id', $user->getKey())
            ->waiting()
            ->first();
    }

    public function leave(WaitlistEntry $entry): void
    {
        if ($entry->isWaiting()) {
            $entry->update(['status' => WaitlistStatus::Cancelled]);
        }
    }

    public function leaveIfWaiting(Event $event, User $user): void
    {
        if ($entry = $this->findWaiting($event, $user)) {
            $this->leave($entry);
        }
    }

    /**
     * Переводит первых из очереди в зарегистрированные, пока есть свободные места.
     * Каждый перевод — отдельная транзакция с блокировкой мероприятия.
     *
     * @return int сколько участников переведено
     */
    public function fillFreeSeats(Event $event): int
    {
        $promoted = 0;

        while ($entry = $this->promoteNext($event)) {
            $entry->user?->notify(new WaitlistPromotedNotification($entry->event));
            $promoted++;
        }

        return $promoted;
    }

    /**
     * Переводит одного (первого) участника из очереди. Null — если мест или ожидающих нет.
     */
    public function promoteNext(Event $event): ?WaitlistEntry
    {
        return DB::transaction(function () use ($event) {
            $event = Event::query()->whereKey($event->getKey())->lockForUpdate()->first();

            if (! $event || $event->isPast() || $event->seatsLeft() <= 0) {
                return null;
            }

            /** @var WaitlistEntry|null $entry */
            $entry = $event->waitingEntries()->lockForUpdate()->first();

            if (! $entry) {
                return null;
            }

            $registration = Registration::query()->firstOrNew([
                'event_id' => $event->getKey(),
                'user_id' => $entry->user_id,
            ]);

            $registration->fill([
                'status' => RegistrationStatus::Registered,
                'cancelled_at' => null,
                'track_id' => $entry->track_id,
                'company' => $entry->company,
            ])->save();

            $entry->update([
                'status' => WaitlistStatus::Promoted,
                'promoted_at' => now(),
            ]);

            return $entry->setRelation('event', $event);
        });
    }
}
