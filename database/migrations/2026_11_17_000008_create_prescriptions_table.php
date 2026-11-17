<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('prescriptions')) {
            return;
        }

        Schema::create('prescriptions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('consultation_id')->constrained('consultations')->restrictOnDelete();
            $table->string('stage', 30)->default('initial');
            $table->string('status', 20)->default('draft');
            $table->timestamp('prescribed_at')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['consultation_id', 'stage'], 'prescriptions_consultation_stage_index');
            $table->index('status');
        });
    }

    public function down(): void
    {
        throw new LogicException('This migration is intentionally irreversible to protect prescription records.');
    }
};
