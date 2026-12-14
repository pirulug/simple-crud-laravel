<?php

namespace Database\Factories;

use App\Models\Person;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory for generating fake Person instances using Faker.
 *
 * Useful both for seeding sample data in development and for creating
 * clean test records in automated tests.
 *
 * @extends Factory<Person>
 */
class PersonFactory extends Factory
{
    /**
     * Define the model's default state for each column.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Generates a realistic name within the 100-character limit.
            'name' => fake()->name(),

            // Generates a valid age between 1 and 99 (up to 3 digits).
            'age' => fake()->numberBetween(1, 99),

            // Generates a safe test email address.
            'email' => fake()->safeEmail(),
        ];
    }
}
