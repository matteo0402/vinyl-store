<?php

namespace Database\Factories;

use App\Models\Track;
use App\Models\Vinyl;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Track>
 */
class TrackFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'vinyl_id' => Vinyl::factory(),
            'title' => $this->faker->sentence(3),
            'side' => $this->faker->randomElement(['A', 'B', 'C', 'D']),
            'position' => $this->faker->numberBetween(1, 6),
            'duration_seconds' => $this->faker->numberBetween(120, 600),
        ];
    }
}
