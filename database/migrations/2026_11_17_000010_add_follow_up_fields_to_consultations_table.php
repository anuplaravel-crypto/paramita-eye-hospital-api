<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consultations', function (Blueprint $table): void {
            if (! Schema::hasColumn('consultations', 'follow_up_plan')) {
                $table->string('follow_up_plan', 40)->nullable();
            }
            if (! Schema::hasColumn('consultations', 'follow_up_note')) {
                $table->text('follow_up_note')->nullable();
            }
        });
    }

    public function down(): void
    {
        throw new LogicException('This migration is intentionally irreversible to protect clinical records.');
    }
};
