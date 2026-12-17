<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\Talk;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Talk>
 */
class TalkFactory extends Factory
{
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'title' => fake()->sentence(3),
            'starts_at' => now()->addMonth()->setTime(18, 30),
            'duration_minutes' => 40,
        ];
    }
}
