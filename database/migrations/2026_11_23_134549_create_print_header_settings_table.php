<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('print_header_settings', function (Blueprint $table): void {
            $table->id();
            $table->enum('document_type', ['consultation_prescription', 'investigation'])->unique();
            $table->string('left_title_bn', 150)->nullable();
            $table->string('left_subtitle_bn', 150)->nullable();
            $table->json('left_details_bn')->nullable();
            $table->string('center_title_bn', 180)->nullable();
            $table->string('center_title_en', 180)->nullable();
            $table->string('center_subtitle_bn', 180)->nullable();
            $table->string('registration_no', 80)->nullable();
            $table->text('address_bn')->nullable();
            $table->json('opening_hours_bn')->nullable();
            $table->string('right_title_en', 180)->nullable();
            $table->string('right_subtitle_en', 180)->nullable();
            $table->json('right_details_en')->nullable();
            $table->string('contact_phone', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('logo_path', 2048)->nullable();
            $table->string('accent_color', 20)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('print_header_settings');
    }
};
