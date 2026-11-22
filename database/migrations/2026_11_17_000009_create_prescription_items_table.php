<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('prescription_items') || ! Schema::hasTable('medicines')) {
            return;
        }

        Schema::create('prescription_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('prescription_id')->constrained('prescriptions')->restrictOnDelete();
            $table->foreignId('medicine_id')->constrained('medicines')->restrictOnDelete();
            $table->string('medicine_name');
            $table->string('strength', 100)->nullable();
            $table->string('dosage_form', 40);
            $table->string('route', 40)->nullable();
            $table->string('dose', 100)->nullable();
            $table->string('frequency', 100)->nullable();
            $table->string('duration', 100)->nullable();
            $table->decimal('quantity', 10, 2)->nullable();
            $table->string('eye_side', 20)->nullable();
            $table->text('instructions')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['prescription_id', 'sort_order'], 'prescription_items_order_index');
        });
    }

    public function down(): void
    {
        throw new LogicException('This migration is intentionally irreversible to protect prescription records.');
    }
};
