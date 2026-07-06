<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE workflow_validations MODIFY COLUMN etape ENUM(
            'soumission',
            'resoumission',
            'validation_comptable',
            'validation_raf',
            'approbation_dg',
            'emission_ordre'
        ) NOT NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE workflow_validations MODIFY COLUMN etape ENUM(
            'soumission',
            'resoumission',
            'validation_comptable',
            'approbation_dg',
            'emission_ordre'
        ) NOT NULL");
    }
};
