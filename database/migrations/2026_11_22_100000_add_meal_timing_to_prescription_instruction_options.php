<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('prescription_instruction_options')
            || Schema::hasColumn('prescription_instruction_options', 'meal_timing')) {
            return;
        }

        Schema::table('prescription_instruction_options', function (Blueprint $table): void {
            $table->string('meal_timing', 30)->nullable()->after('instruction');
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('prescription_instruction_options')
            && Schema::hasColumn('prescription_instruction_options', 'meal_timing')) {
            Schema::table('prescription_instruction_options', function (Blueprint $table): void {
                $table->dropColumn('meal_timing');
            });
        }
    }
};
