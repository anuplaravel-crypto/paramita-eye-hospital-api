<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('medicines')) {
            return;
        }

        Schema::create('medicines', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('generic_name')->nullable();
            $table->string('brand_name')->nullable();
            $table->string('strength', 100)->nullable();
            $table->string('dosage_form', 40);
            $table->string('category', 60)->nullable();
            $table->string('route', 40)->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['name', 'dosage_form'], 'medicines_name_form_index');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        throw new LogicException('This migration is intentionally irreversible to protect medicine records.');
    }
};
