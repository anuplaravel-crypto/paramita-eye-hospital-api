<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consultations', function (Blueprint $table): void {
            if (! Schema::hasColumn('consultations', 'operation_procedure')) {
                $table->string('operation_procedure', 255)->nullable();
            }
            if (! Schema::hasColumn('consultations', 'operation_eye_side')) {
                $table->string('operation_eye_side', 20)->nullable();
            }
        });
    }

    public function down(): void
    {
        throw new LogicException('This migration is intentionally irreversible to protect clinical recommendations.');
    }
};
