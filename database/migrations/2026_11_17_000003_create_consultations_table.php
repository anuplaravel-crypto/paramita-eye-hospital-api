<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('consultations')) {
            return;
        }

        Schema::create('consultations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('appointment_serial_number')->unique()
                ->constrained('appointments', 'serial_number')->restrictOnDelete();
            $table->foreignId('doctor_id')->constrained('users')->restrictOnDelete();
            $table->text('chief_complaint')->nullable();
            $table->string('affected_eye', 20)->nullable();
            $table->string('visual_acuity', 100)->nullable();
            $table->longText('examination_findings')->nullable();
            $table->longText('assessment')->nullable();
            $table->longText('notes')->nullable();
            $table->string('status', 24)->default('in_progress');
            $table->timestamp('started_at')->useCurrent();
            $table->timestamp('completed_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        throw new LogicException('This migration is intentionally irreversible to protect clinical records.');
    }
};
