<?php

namespace Database\Factories;

use App\Enums\WaitlistStatus;
use App\Models\Event;
use App\Models\User;
use App\Models\WaitlistEntry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WaitlistEntry>
 */
class WaitlistEntryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'user_id' => User::factory(),
            'status' => WaitlistStatus::Waiting,
            'queued_at' => now(),
        ];
    }
}
