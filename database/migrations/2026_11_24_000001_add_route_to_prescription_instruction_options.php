<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('prescription_instruction_options')
            || Schema::hasColumn('prescription_instruction_options', 'route')) {
            return;
        }

        Schema::table('prescription_instruction_options', function (Blueprint $table): void {
            $table->string('route', 20)->nullable()->after('dosage_form_id');
        });
    }

    public function down(): void
    {
        throw new LogicException('This migration is intentionally irreversible to preserve prescription option data.');
    }
};
