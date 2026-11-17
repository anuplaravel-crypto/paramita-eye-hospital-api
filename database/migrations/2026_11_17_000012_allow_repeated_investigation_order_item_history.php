<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('investigation_order_items', function (Blueprint $table): void {
            $table->dropUnique('investigation_order_item_pair_unique');
            $table->index(
                ['investigation_order_id', 'investigation_id'],
                'investigation_order_item_pair_index'
            );
        });
    }

    public function down(): void
    {
        throw new LogicException('This migration is intentionally irreversible to preserve investigation order history.');
    }
};
