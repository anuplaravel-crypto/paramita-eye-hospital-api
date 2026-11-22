<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('prescription_instruction_options')) {
            return;
        }

        $columns = collect(Schema::getColumns('prescription_instruction_options'))->keyBy('name');
        $indexes = collect(Schema::getIndexes('prescription_instruction_options'))->keyBy('name');
        $foreignKeys = collect(Schema::getForeignKeys('prescription_instruction_options'));
        $hasDosageForeignKey = $foreignKeys->contains(fn (array $foreignKey): bool =>
            in_array('dosage_form_id', $foreignKey['columns'], true)
            && $foreignKey['foreign_table'] === 'dosages'
        );
        $targetIndex = 'prescription_options_type_form_active_order_index';
        $oldIndex = 'prescription_options_form_active_order_index';

        $needsChanges = ! $columns->has('option_type')
            || ! ($columns->get('dosage_form_id')['nullable'] ?? false)
            || ! ($columns->get('dose')['nullable'] ?? false)
            || ! ($columns->get('frequency')['nullable'] ?? false)
            || ! ($columns->get('duration')['nullable'] ?? false)
            || ! $indexes->has($targetIndex)
            || $indexes->has($oldIndex)
            || ! $hasDosageForeignKey;

        if (! $needsChanges) {
            return;
        }

        Schema::table('prescription_instruction_options', function (Blueprint $table) use (
            $columns,
            $indexes,
            $hasDosageForeignKey,
            $targetIndex,
            $oldIndex
        ): void {
            if ($hasDosageForeignKey) {
                $table->dropForeign(['dosage_form_id']);
            }
            if ($indexes->has($oldIndex)) {
                $table->dropIndex($oldIndex);
            }
            if (! $columns->has('option_type')) {
                $table->string('option_type', 20)->default('dose')->after('dosage_form_id');
            }
            if (! ($columns->get('dosage_form_id')['nullable'] ?? false)) {
                $table->unsignedBigInteger('dosage_form_id')->nullable()->change();
            }
            if (! ($columns->get('dose')['nullable'] ?? false)) {
                $table->string('dose', 100)->nullable()->change();
            }
            if (! ($columns->get('frequency')['nullable'] ?? false)) {
                $table->string('frequency', 100)->nullable()->change();
            }
            if (! ($columns->get('duration')['nullable'] ?? false)) {
                $table->string('duration', 100)->nullable()->change();
            }
            if (! $indexes->has($targetIndex)) {
                $table->index(
                    ['dosage_form_id', 'option_type', 'is_active', 'sort_order'],
                    $targetIndex
                );
            }
            if (! $hasDosageForeignKey) {
                $table->foreign('dosage_form_id')->references('id')->on('dosages')->restrictOnDelete();
            }
        });
    }

    public function down(): void
    {
        throw new LogicException('This migration is intentionally irreversible to protect prescription option data.');
    }
};
