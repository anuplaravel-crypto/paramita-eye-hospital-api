<?php

namespace Database\Factories;

use App\Models\Patient;
use App\Models\PrescriptionIntake;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PrescriptionIntake>
 */
class PrescriptionIntakeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'patient_id' => Patient::factory(),
            'patient_name' => fake()->name(),
            'patient_age' => fake()->numberBetween(0, 100),
            'patient_gender' => fake()->randomElement(['male', 'female', 'other']),
            'patient_phone' => '01'.fake()->randomElement(['3', '4', '5', '6', '7', '8', '9']).fake()->numerify('########'),
            'status' => 'draft',
            'created_by' => User::factory(),
        ];
    }
}
