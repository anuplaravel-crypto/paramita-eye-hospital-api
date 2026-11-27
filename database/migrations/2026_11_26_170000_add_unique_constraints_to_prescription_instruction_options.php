<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('prescription_instruction_options')) {
            return;
        }

        if (! Schema::hasColumn('prescription_instruction_options', 'advice_hash')) {
            Schema::table('prescription_instruction_options', function (Blueprint $table): void {
                $table->char('advice_hash', 64)->nullable()->after('advice');
            });
        }

        DB::table('prescription_instruction_options')
            ->whereNotNull('advice')
            ->orderBy('id')
            ->get(['id', 'advice'])
            ->each(function (object $option): void {
                DB::table('prescription_instruction_options')
                    ->where('id', $option->id)
                    ->update(['advice_hash' => hash('sha256', mb_strtolower(trim($option->advice), 'UTF-8'))]);
            });

        Schema::table('prescription_instruction_options', function (Blueprint $table): void {
            $table->unique('advice_hash', 'prescription_instruction_options_advice_hash_unique');
            $table->unique('next_visit', 'prescription_instruction_options_next_visit_unique');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('prescription_instruction_options')) {
            return;
        }

        Schema::table('prescription_instruction_options', function (Blueprint $table): void {
            $table->dropUnique('prescription_instruction_options_advice_hash_unique');
            $table->dropUnique('prescription_instruction_options_next_visit_unique');
            $table->dropColumn('advice_hash');
        });
    }
};
