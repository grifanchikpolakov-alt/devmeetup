<?php

namespace Database\Factories;

use App\Enums\TrackColor;
use App\Models\Track;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Track>
 */
class TrackFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->word();

        return [
            'name' => Str::ucfirst($name),
            'slug' => Str::slug($name),
            'color' => fake()->randomElement(TrackColor::cases()),
            'sort' => 0,
        ];
    }
}
