<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('investigation_order_items')) {
            return;
        }

        Schema::create('investigation_order_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('investigation_order_id')
                ->constrained('investigation_orders')->restrictOnDelete();
            $table->foreignId('investigation_id')->constrained('investigations')->restrictOnDelete();
            $table->decimal('price', 10, 2);
            $table->decimal('doctor_discount', 10, 2)->default(0);
            $table->string('status', 20)->default('pending');
            $table->timestamp('cancelled_at')->nullable();
            $table->foreignId('cancelled_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('cancellation_reason')->nullable();
            $table->timestamps();

            $table->unique(
                ['investigation_order_id', 'investigation_id'],
                'investigation_order_item_pair_unique'
            );
            $table->index(['investigation_order_id', 'status'], 'investigation_order_items_status_index');
        });
    }

    public function down(): void
    {
        throw new LogicException('This migration is intentionally irreversible to protect clinical records.');
    }
};
