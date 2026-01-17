<?php

namespace Database\Factories;

use App\Models\Artist;
use App\Models\Label;
use App\Models\Vinyl;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vinyl>
 */
class VinylFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->unique()->sentence(2);

        return [
            'artist_id' => Artist::factory(),
            'label_id' => Label::factory(),
            'title' => $title,
            'description' => $this->faker->paragraph(2),
            'slug' => str($title)->slug(),
            'size' => $this->faker->randomElement(['7', '10', '12']),
            'speed' => $this->faker->randomElement(['33', '45', '78']),
            'vinyl_count' => $this->faker->numberBetween(1, 5),
            'condition' => $this->faker->randomElement(['new', 'used', 'very good']),
            'price' => $this->faker->randomFloat(2, 10, 2500),
            'release_year' => $this->faker->year(),
            'country' => $this->faker->country(),
            'stock' => $this->faker->numberBetween(0, 100),
        ];
    }
}
