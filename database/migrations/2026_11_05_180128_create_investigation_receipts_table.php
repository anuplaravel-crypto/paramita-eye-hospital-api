<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('investigation_receipts', function (Blueprint $table): void {
            $table->id();
            $table->date('receipt_date');
            $table->string('investigation_type', 20)->nullable();
            $table->string('receipt_number')->unique();
            $table->string('patient_name');
            $table->string('contact_number')->nullable();
            $table->string('doctor_name')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investigation_receipts');
    }
};
