<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->randomElement(['Workshop', 'Přednáška', 'Seminář', 'Turnaj']).': '
                .fake()->randomElement(['Laravel', 'sítě', 'databáze', 'webdesign', 'robotika']),
            'location' => fake()->randomElement(['Praha', 'Brno', 'Ostrava', 'Plzeň']),
            'starts_at' => now()->addDays(fake()->numberBetween(1, 120))->setTime(17, 0),
            'capacity' => fake()->numberBetween(5, 50),
            'published' => true,
        ];
    }
}
