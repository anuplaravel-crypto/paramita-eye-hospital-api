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

        if (! Schema::hasColumn('prescription_instruction_options', 'next_visit')) {
            Schema::table('prescription_instruction_options', function (Blueprint $table): void {
                $table->string('next_visit', 100)->nullable()->after('advice');
            });
        }

        $nextVisitOptions = [
            '১ দিন পরে আসবেন।',
            '২ দিন পরে আসবেন।',
            '৩ দিন পরে আসবেন।',
            '৪ দিন পরে আসবেন।',
            '৫ দিন পরে আসবেন।',
            '৬ দিন পরে আসবেন।',
            '৭ দিন পরে আসবেন।',
            '১০ দিন পরে আসবেন।',
            '১৫ দিন পরে আসবেন।',
            '২০ দিন পরে আসবেন।',
            '১ মাস পরে আসবেন।',
            '২ মাস পরে আসবেন।',
            '৩ মাস পরে আসবেন।',
        ];

        foreach ($nextVisitOptions as $sortOrder => $nextVisit) {
            $exists = DB::table('prescription_instruction_options')
                ->where('option_type', 'next_visit')
                ->where('next_visit', $nextVisit)
                ->exists();

            if (! $exists) {
                DB::table('prescription_instruction_options')->insert([
                    'dosage_form_id' => null,
                    'route' => null,
                    'option_type' => 'next_visit',
                    'dose' => null,
                    'frequency' => null,
                    'duration' => null,
                    'instruction' => null,
                    'meal_timing' => null,
                    'advice' => null,
                    'next_visit' => $nextVisit,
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
        throw new LogicException('This migration is intentionally irreversible to preserve next visit options.');
    }
};
