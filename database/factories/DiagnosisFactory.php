<?php

namespace Database\Factories;

use App\Models\Diagnosis;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Diagnosis> */
class DiagnosisFactory extends Factory
{
    protected $model = Diagnosis::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'category' => fake()->randomElement(Diagnosis::CATEGORIES),
            'name' => fake()->unique()->words(2, true),
            'description' => fake()->optional()->sentence(),
            'sort_order' => fake()->numberBetween(0, 100),
            'is_active' => true,
        ];
    }
}
