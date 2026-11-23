<?php

namespace Database\Factories;

use App\Models\PrintHeaderSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PrintHeaderSetting>
 */
class PrintHeaderSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'document_type' => fake()->unique()->randomElement(['consultation_prescription', 'investigation']),
            'left_title_bn' => null,
            'left_subtitle_bn' => null,
            'left_details_bn' => null,
            'center_title_bn' => null,
            'center_title_en' => fake()->company(),
            'center_subtitle_bn' => null,
            'registration_no' => null,
            'address_bn' => null,
            'opening_hours_bn' => null,
            'right_title_en' => null,
            'right_subtitle_en' => null,
            'right_details_en' => null,
            'contact_phone' => fake()->phoneNumber(),
            'email' => fake()->safeEmail(),
            'logo_path' => null,
            'accent_color' => '#287048',
            'is_active' => true,
        ];
    }
}
