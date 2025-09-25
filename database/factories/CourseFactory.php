<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('-2 months', '+1 month');
        $end = (clone $start)->modify('+'.rand(5, 30).' days');

        return [
            'category_id' => rand(1, 8),
            'instructor_id' => \App\Models\User::inRandomOrder()->first()->id,
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph,
            'start_date' => $start,
            'end_date' => $end,
            'price' => $this->faker->randomFloat(2, 50, 1000),
            'status' => $this->faker->randomElement(['Open', 'Pause', 'Completed']),
            'created_at' => now()->subDays(rand(1, 60)),
        ];
    }
}
