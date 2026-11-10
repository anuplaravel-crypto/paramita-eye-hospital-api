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
        Schema::table('users', function (Blueprint $table) {
            $table->string('specialty')->nullable()->after('phone');
            $table->text('qualifications')->nullable()->after('specialty');
            $table->string('bmdc_registration_number', 100)->nullable()->after('qualifications');
            $table->unsignedTinyInteger('years_of_experience')->nullable()->after('bmdc_registration_number');
            $table->string('type', 20)->nullable()->after('years_of_experience');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'specialty',
                'qualifications',
                'bmdc_registration_number',
                'years_of_experience',
                'type',
            ]);
        });
    }
};
