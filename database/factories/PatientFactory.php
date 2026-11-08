<?php

namespace Database\Factories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Patient>
 */
class PatientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'age' => fake()->numberBetween(0, 100),
            'gender' => fake()->randomElement(['male', 'female', 'other']),
            'phone' => '01'.fake()->randomElement(['3', '4', '5', '6', '7', '8', '9']).fake()->numerify('########'),
        ];
    }
}
