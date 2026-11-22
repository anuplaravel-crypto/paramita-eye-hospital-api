<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('prescription_items')) {
            return;
        }

        Schema::table('prescription_items', function (Blueprint $table): void {
            if (! Schema::hasColumn('prescription_items', 'status')) {
                $table->string('status', 20)->default('active');
            }
            if (! Schema::hasColumn('prescription_items', 'cancelled_at')) {
                $table->timestamp('cancelled_at')->nullable();
            }
            if (! Schema::hasColumn('prescription_items', 'cancelled_by_user_id')) {
                $table->foreignId('cancelled_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('prescription_items', 'cancellation_reason')) {
                $table->text('cancellation_reason')->nullable();
            }
        });
    }

    public function down(): void
    {
        throw new LogicException('This migration is intentionally irreversible to protect prescription records.');
    }
};
