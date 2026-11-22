<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('prescription_items')) {
            $this->normalizeExistingTable();

            return;
        }

        Schema::create('prescription_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('prescription_id')->constrained('prescriptions')->restrictOnDelete();
            $table->foreignId('medicine_id')->constrained('medicines')->restrictOnDelete();
            $table->foreignId('dosage_form_id')->constrained('dosages');
            $table->string('medicine_name');
            $table->string('strength', 100)->nullable();
            $table->string('route', 40)->nullable();
            $table->string('dose', 100)->nullable();
            $table->string('frequency', 100)->nullable();
            $table->string('duration', 100)->nullable();
            $table->decimal('quantity', 10, 2)->nullable();
            $table->string('eye_side', 20)->nullable();
            $table->text('instructions')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('status', 20)->default('active');
            $table->timestamp('cancelled_at')->nullable();
            $table->foreignId('cancelled_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('cancellation_reason')->nullable();
            $table->timestamps();

            $table->index(['prescription_id', 'sort_order'], 'prescription_items_order_index');
            $table->index('dosage_form_id');
        });
    }

    private function normalizeExistingTable(): void
    {
        $hasDosageName = Schema::hasColumn('prescription_items', 'dosage_form');
        $hasDosageId = Schema::hasColumn('prescription_items', 'dosage_form_id');

        if (! $hasDosageId) {
            if (! Schema::hasTable('dosages') || ! $hasDosageName) {
                throw new RuntimeException('Prescription items require an existing dosage form or dosage form ID.');
            }

            Schema::table('prescription_items', function (Blueprint $table): void {
                $table->foreignId('dosage_form_id')->nullable()->constrained('dosages');
            });
        }

        if ($hasDosageName) {
            DB::table('prescription_items')
                ->select(['id', 'dosage_form'])
                ->orderBy('id')
                ->chunkById(500, function ($items): void {
                    foreach ($items as $item) {
                        $name = trim((string) $item->dosage_form);
                        if ($name === '') {
                            throw new RuntimeException("Prescription item {$item->id} has an empty dosage form.");
                        }

                        $dosage = DB::table('dosages')
                            ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                            ->first();

                        $dosageId = $dosage?->id ?? DB::table('dosages')->insertGetId([
                            'name' => $name,
                            'sort_order' => 0,
                            'is_active' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        DB::table('prescription_items')->where('id', $item->id)->update([
                            'dosage_form_id' => $dosageId,
                        ]);
                    }
                });
        }

        if (DB::table('prescription_items')->whereNull('dosage_form_id')->exists()) {
            throw new RuntimeException('One or more prescription items could not be assigned a dosage form.');
        }

        Schema::table('prescription_items', function (Blueprint $table) use ($hasDosageName): void {
            $table->unsignedBigInteger('dosage_form_id')->nullable(false)->change();
            if ($hasDosageName) {
                $table->dropColumn('dosage_form');
            }
            $table->index('dosage_form_id');

            if (! Schema::hasColumn('prescription_items', 'status')) {
                $table->string('status', 20)->default('active');
            }
            if (! Schema::hasColumn('prescription_items', 'cancelled_at')) {
                $table->timestamp('cancelled_at')->nullable();
            }
            if (! Schema::hasColumn('prescription_items', 'cancelled_by_user_id')) {
                $table->foreignId('cancelled_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            }
            if (! Schema::hasColumn('prescription_items', 'cancellation_reason')) {
                $table->text('cancellation_reason')->nullable();
            }
        });
    }

    public function down(): void
    {
        throw new LogicException('This migration is intentionally irreversible to protect prescription records.');
    }
};
