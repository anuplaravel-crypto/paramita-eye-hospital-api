<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('technician_commission_rates', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('investigation_id')->unique()->constrained('investigations')->cascadeOnDelete();
            $table->decimal('commission_amount', 10, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('technician_commission_rates');
    }
};
