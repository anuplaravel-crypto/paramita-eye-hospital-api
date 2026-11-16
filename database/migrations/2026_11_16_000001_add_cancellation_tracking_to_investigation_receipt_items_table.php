<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('investigation_receipt_items', function (Blueprint $table): void {
            $table->string('status', 20)->default('active')->after('investigation_done_by_user_id');
            $table->timestamp('cancelled_at')->nullable()->after('status');
            $table->foreignId('cancelled_by_user_id')->nullable()->after('cancelled_at')
                ->constrained('users')->nullOnDelete();
            $table->index('status', 'receipt_items_status_index');
        });
    }

    public function down(): void
    {
        Schema::table('investigation_receipt_items', function (Blueprint $table): void {
            $table->dropIndex('receipt_items_status_index');
            $table->dropConstrainedForeignId('cancelled_by_user_id');
            $table->dropColumn(['status', 'cancelled_at']);
        });
    }
};
