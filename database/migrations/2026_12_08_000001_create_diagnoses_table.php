<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diagnoses', function (Blueprint $table): void {
            $table->id();
            $table->string('category', 100);
            $table->string('name', 255);
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['category', 'name'], 'diagnoses_category_name_unique');
            $table->index(['category', 'is_active', 'sort_order'], 'diagnoses_category_active_order_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diagnoses');
    }
};
