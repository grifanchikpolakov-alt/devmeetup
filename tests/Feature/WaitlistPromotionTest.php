<?php

namespace Tests\Feature;

use App\Enums\RegistrationOutcome;
use App\Enums\WaitlistStatus;
use App\Models\Event;
use App\Models\User;
use App\Notifications\WaitlistPromotedNotification;
use App\Services\RegistrationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/**
 * Ключевое бизнес-правило: при освобождении места первый из листа
 * ожидания автоматически становится зарегистрированным.
 */
class WaitlistPromotionTest extends TestCase
{
    use RefreshDatabase;

    private RegistrationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        $this->service = app(RegistrationService::class);
    }

    public function test_participant_goes_to_waitlist_when_event_is_full(): void
    {
        $event = Event::factory()->capacity(1)->create();

        $this->assertSame(RegistrationOutcome::Registered, $this->service->register($event, User::factory()->create()));
        $this->assertSame(RegistrationOutcome::Waitlisted, $this->service->register($event, User::factory()->create()));

        $this->assertSame(1, $event->fresh()->seatsTaken());
        $this->assertSame(1, $event->waitingEntries()->count());
    }

    public function test_first_in_queue_is_promoted_when_registration_is_cancelled(): void
    {
        $event = Event::factory()->capacity(1)->create();
        [$holder, $first, $second] = User::factory()->count(3)->create();

        $this->service->register($event, $holder);
        $this->service->register($event, $first);
        $this->travel(1)->seconds();
        $this->service->register($event, $second);

        $registration = $event->registrations()->where('user_id', $holder->id)->first();
        $this->service->cancel($registration);

        $this->assertTrue($event->activeRegistrations()->where('user_id', $first->id)->exists());
        $this->assertFalse($event->activeRegistrations()->where('user_id', $second->id)->exists());
        $this->assertSame(WaitlistStatus::Promoted, $first->waitlistEntries()->first()->status);
        $this->assertSame(1, $event->fresh()->seatsTaken());

        Notification::assertSentTo($first, WaitlistPromotedNotification::class);
        Notification::assertNotSentTo($second, WaitlistPromotedNotification::class);
    }

    public function test_deleting_registration_also_promotes(): void
    {
        $event = Event::factory()->capacity(1)->create();
        [$holder, $waiting] = User::factory()->count(2)->create();

        $this->service->register($event, $holder);
        $this->service->register($event, $waiting);

        $event->registrations()->where('user_id', $holder->id)->first()->delete();

        $this->assertTrue($event->activeRegistrations()->where('user_id', $waiting->id)->exists());
    }

    public function test_increasing_capacity_promotes_waiting_participants(): void
    {
        $event = Event::factory()->capacity(1)->create();
        $users = User::factory()->count(3)->create();

        $users->each(fn (User $u) => $this->service->register($event, $u));
        $this->assertSame(2, $event->waitingEntries()->count());

        $event->update(['capacity' => 3]);

        $this->assertSame(3, $event->fresh()->seatsTaken());
        $this->assertSame(0, $event->waitingEntries()->count());
    }

    public function test_cannot_register_for_past_event(): void
    {
        $event = Event::factory()->past()->create();

        $this->expectException(\App\Exceptions\RegistrationClosedException::class);
        $this->service->register($event, User::factory()->create());
    }
}
