<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
         $first = $this->faker->firstName;
         $last = $this->faker->lastName;

        return [
            'category_id' => rand(1, 8),
            'first_name' => $first,
            'last_name' => $last,
            'full_name' => $first . ' ' . $last,
            'email' => $this->faker->unique()->safeEmail,
            'email_verified_at' => now()->subDays(rand(1, 30)),
            'password' => bcrypt('12341234'),
            'gender' => $this->faker->randomElement(['Male', 'Female']),
            'phone' => $this->faker->phoneNumber,
            'status' => $this->faker->randomElement(['Active', 'InActive']),
            'created_at' => now()->subDays(rand(1, 60)),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
