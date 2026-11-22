<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dosages', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 40)->unique();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $dosages = collect([
            'Eye Drops',
            'Eye Gel',
            'Eye Ointment',
            'Tablet',
            'Capsule',
            'Syrup',
            'Suspension',
            'Ointment',
            'Gel',
            'Powder for Suspension',
        ]);

        if (Schema::hasTable('medicines')) {
            $dosages = $dosages->merge(
                DB::table('medicines')->whereNotNull('dosage_form')->distinct()->pluck('dosage_form')
            );
        }

        $timestamp = now();
        DB::table('dosages')->insertOrIgnore(
            $dosages->map(fn (string $name, int $index): array => [
                'name' => trim($name),
                'sort_order' => $index,
                'is_active' => true,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ])->filter(fn (array $dosage): bool => $dosage['name'] !== '')
                ->unique(fn (array $dosage): string => mb_strtolower($dosage['name']))
                ->values()
                ->all()
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('dosages');
    }
};
