<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    public function definition(): array
    {
        $number = fake()->unique()->numberBetween(1, 9999);

        return [
            'number' => $number,
            'title' => "ДевМитап #{$number}",
            'subtitle' => fake()->randomElement(['Весна', 'Лето', 'Осень', 'Зима']),
            'slug' => "devmitap-{$number}",
            'excerpt' => 'Четыре доклада от инженеров, живые вопросы и разговоры с коллегами после программы.',
            'starts_at' => now()->addMonth()->setTime(18, 0),
            'city' => 'Москва',
            'venue' => 'лофт «Код»',
            'capacity' => 120,
            'registration_open' => true,
            'is_published' => true,
        ];
    }

    public function past(): static
    {
        return $this->state(fn () => ['starts_at' => now()->subMonth()->setTime(18, 0)]);
    }

    public function capacity(int $seats): static
    {
        return $this->state(fn () => ['capacity' => $seats]);
    }
}
