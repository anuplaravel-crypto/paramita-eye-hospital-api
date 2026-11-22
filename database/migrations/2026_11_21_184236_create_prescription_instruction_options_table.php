<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('prescription_instruction_options')) {
            return;
        }

        Schema::create('prescription_instruction_options', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('dosage_form_id')->nullable()->constrained('dosages')->restrictOnDelete();
            $table->string('option_type', 20);
            $table->string('dose', 100)->nullable();
            $table->string('frequency', 100)->nullable();
            $table->string('duration', 100)->nullable();
            $table->text('instruction')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['dosage_form_id', 'option_type', 'is_active', 'sort_order'], 'prescription_options_type_form_active_order_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescription_instruction_options');
    }
};
