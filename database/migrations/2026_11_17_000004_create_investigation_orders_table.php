<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('investigation_orders')) {
            return;
        }

        Schema::create('investigation_orders', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('consultation_id')->constrained('consultations')->restrictOnDelete();
            $table->timestamp('ordered_at')->useCurrent();
            $table->date('valid_until')->nullable();
            $table->string('status', 20)->default('open');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['consultation_id', 'status'], 'investigation_orders_consult_status_index');
        });
    }

    public function down(): void
    {
        throw new LogicException('This migration is intentionally irreversible to protect clinical records.');
    }
};
