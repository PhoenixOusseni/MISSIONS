<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE demandes_personnel
            MODIFY COLUMN type_conge ENUM(
                'annuel',
                'maladie',
                'maternite',
                'paternite',
                'exceptionnel',
                'sans_solde',
                'permission',
                'recuperation'
            ) NULL
        ");
    }

    public function down(): void
    {
        DB::statement("
            UPDATE demandes_personnel
            SET type_conge = 'exceptionnel'
            WHERE type_conge IN ('permission', 'recuperation')
        ");

        DB::statement("
            ALTER TABLE demandes_personnel
            MODIFY COLUMN type_conge ENUM(
                'annuel',
                'maladie',
                'maternite',
                'paternite',
                'exceptionnel',
                'sans_solde'
            ) NULL
        ");
    }
};
