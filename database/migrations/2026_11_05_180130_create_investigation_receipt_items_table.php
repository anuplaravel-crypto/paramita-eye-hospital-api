<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('investigation_receipt_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('investigation_receipt_id')->constrained('investigation_receipts')->cascadeOnDelete();
            $table->foreignId('investigation_id')->constrained('investigations')->restrictOnDelete();
            $table->decimal('price', 10, 2);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('customer_requested_discount', 10, 2)->default(0);
            $table->decimal('agent_commission', 10, 2)->nullable();
            $table->decimal('doctor_commission', 10, 2)->nullable();
            $table->foreignId('investigation_done_by_user_id')->nullable();
            $table->timestamps();

            $table->unique(
                ['investigation_receipt_id', 'investigation_id'],
                'investigation_receipt_pair_unique'
            );
            $table->foreign('investigation_done_by_user_id', 'receipt_item_done_by_user_fk')
                ->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investigation_receipt_items');
    }
};
