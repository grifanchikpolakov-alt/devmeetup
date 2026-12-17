<?php

namespace Database\Factories;

use App\Models\Talk;
use App\Models\Video;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Video>
 */
class VideoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'talk_id' => Talk::factory(),
            'duration_seconds' => fake()->numberBetween(1800, 3000),
            'is_published' => true,
            'published_at' => now()->subDay(),
        ];
    }
}
