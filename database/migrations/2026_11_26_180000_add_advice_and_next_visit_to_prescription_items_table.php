<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('prescription_items')) {
            return;
        }

        Schema::table('prescription_items', function (Blueprint $table): void {
            if (! Schema::hasColumn('prescription_items', 'advice')) {
                $table->json('advice')->nullable()->after('instructions');
            }

            if (! Schema::hasColumn('prescription_items', 'next_visit')) {
                $table->string('next_visit', 100)->nullable()->after('advice');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('prescription_items')) {
            return;
        }

        Schema::table('prescription_items', function (Blueprint $table): void {
            if (Schema::hasColumn('prescription_items', 'next_visit')) {
                $table->dropColumn('next_visit');
            }

            if (Schema::hasColumn('prescription_items', 'advice')) {
                $table->dropColumn('advice');
            }
        });
    }
};
