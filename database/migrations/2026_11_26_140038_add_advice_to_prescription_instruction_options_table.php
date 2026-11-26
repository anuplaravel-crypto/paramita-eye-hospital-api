<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('prescription_instruction_options')) {
            return;
        }

        if (! Schema::hasColumn('prescription_instruction_options', 'advice')) {
            Schema::table('prescription_instruction_options', function (Blueprint $table): void {
                $table->text('advice')->nullable()->after('meal_timing');
            });
        }

        $adviceOptions = [
            'কালো চশমা ব্যবহার করবেন।',
            'আক্রান্ত চোখে পানি লাগাবেন না।',
        ];

        foreach ($adviceOptions as $sortOrder => $advice) {
            $exists = DB::table('prescription_instruction_options')
                ->where('option_type', 'advice')
                ->where('advice', $advice)
                ->exists();

            if (! $exists) {
                DB::table('prescription_instruction_options')->insert([
                    'dosage_form_id' => null,
                    'route' => null,
                    'option_type' => 'advice',
                    'dose' => null,
                    'frequency' => null,
                    'duration' => null,
                    'instruction' => null,
                    'meal_timing' => null,
                    'advice' => $advice,
                    'sort_order' => $sortOrder,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        throw new LogicException('This migration is intentionally irreversible to preserve prescription advice records.');
    }
};
