<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('investigation_receipts', function (Blueprint $table): void {
            $table->dropUnique('investigation_receipts_receipt_number_unique');
            $table->unique(
                ['investigation_type', 'receipt_number'],
                'investigation_receipts_type_number_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('investigation_receipts', function (Blueprint $table): void {
            $table->dropUnique('investigation_receipts_type_number_unique');
            $table->unique('receipt_number');
        });
    }
};
