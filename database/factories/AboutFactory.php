<?php

namespace Database\Factories;

use App\Models\About;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Home;

/**
 * @extends Factory<About>
 */
class AboutFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'Title'=>fake()->sentence(),
            'Semester'=>fake()->randomDigitNotNull(),
            'Progress akademik'=>fake()->numberBetween(1, 3),
            'kampus_id'=>Home::factory()
        ];
    }
}
