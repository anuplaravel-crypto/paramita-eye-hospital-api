<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('technician_commissions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('investigation_receipt_item_id')->unique()
                ->constrained('investigation_receipt_items')->cascadeOnDelete();
            $table->foreignId('technician_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('technician_name')->nullable();
            $table->foreignId('investigation_id')->constrained('investigations')->restrictOnDelete();
            $table->string('investigation_name');
            $table->foreignId('technician_commission_rate_id')->nullable()
                ->constrained('technician_commission_rates')->nullOnDelete();
            $table->decimal('commission_amount', 10, 2)->default(0);
            $table->string('status', 20)->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->foreignId('paid_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('payment_reference')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['technician_id', 'status'], 'technician_commissions_technician_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('technician_commissions');
    }
};
