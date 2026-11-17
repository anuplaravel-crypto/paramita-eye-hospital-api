<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('investigation_receipt_items', 'investigation_order_item_id')) {
            return;
        }

        Schema::table('investigation_receipt_items', function (Blueprint $table): void {
            $table->unsignedBigInteger('investigation_order_item_id')->nullable()->unique();
            $table->foreign('investigation_order_item_id', 'receipt_item_order_item_fk')
                ->references('id')->on('investigation_order_items')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        throw new LogicException('This migration is intentionally irreversible to protect billing records.');
    }
};
