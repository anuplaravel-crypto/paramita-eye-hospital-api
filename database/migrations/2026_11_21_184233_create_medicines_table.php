<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('medicines')) {
            $this->normalizeExistingTable();

            return;
        }

        Schema::create('medicines', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('generic_name')->nullable();
            $table->string('brand_name')->nullable();
            $table->string('strength', 100)->nullable();
            $table->foreignId('dosage_form_id')->constrained('dosages');
            $table->string('category', 60)->nullable();
            $table->string('route', 40)->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['name', 'dosage_form_id'], 'medicines_name_form_index');
            $table->index('is_active');
        });
    }

    private function normalizeExistingTable(): void
    {
        if (Schema::hasColumn('medicines', 'dosage_form_id')) {
            return;
        }

        if (! Schema::hasTable('dosages') || ! Schema::hasColumn('medicines', 'dosage_form')) {
            throw new RuntimeException('The medicines and dosages tables must exist before normalizing dosage forms.');
        }

        Schema::table('medicines', function (Blueprint $table): void {
            $table->foreignId('dosage_form_id')->nullable()->constrained('dosages');
        });

        DB::table('medicines')->select(['id', 'dosage_form'])->orderBy('id')->chunkById(500, function ($medicines): void {
            foreach ($medicines as $medicine) {
                $name = trim((string) $medicine->dosage_form);
                if ($name === '') {
                    throw new RuntimeException("Medicine {$medicine->id} has an empty dosage form and cannot be migrated.");
                }

                $dosage = DB::table('dosages')
                    ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                    ->first();

                if ($dosage === null) {
                    $dosageId = DB::table('dosages')->insertGetId([
                        'name' => $name,
                        'sort_order' => 0,
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } else {
                    $dosageId = $dosage->id;
                }

                DB::table('medicines')->where('id', $medicine->id)->update(['dosage_form_id' => $dosageId]);
            }
        });

        if (DB::table('medicines')->whereNull('dosage_form_id')->exists()) {
            throw new RuntimeException('One or more medicines could not be assigned a dosage form.');
        }

        Schema::table('medicines', function (Blueprint $table): void {
            $table->unsignedBigInteger('dosage_form_id')->nullable(false)->change();
            $table->dropIndex('medicines_name_form_index');
            $table->dropColumn('dosage_form');
            $table->index(['name', 'dosage_form_id'], 'medicines_name_form_index');
        });
    }

    public function down(): void
    {
        throw new LogicException('This migration is intentionally irreversible to protect medicine records.');
    }
};
