<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('prescription_items')
            || Schema::hasColumn('prescription_items', 'meal_timing')) {
            return;
        }

        Schema::table('prescription_items', function (Blueprint $table): void {
            $table->string('meal_timing', 100)->nullable()->after('duration');
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('prescription_items')
            && Schema::hasColumn('prescription_items', 'meal_timing')) {
            Schema::table('prescription_items', function (Blueprint $table): void {
                $table->dropColumn('meal_timing');
            });
        }
    }
};
