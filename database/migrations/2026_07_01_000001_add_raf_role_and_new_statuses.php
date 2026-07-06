<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Ajouter le rôle 'raf' au enum users.role
        DB::statement("
            ALTER TABLE users
            MODIFY COLUMN role ENUM('agent','chef_comptable','dg','agent_comptable','admin','raf')
            DEFAULT 'agent'
        ");

        // Ajouter les nouveaux statuts de mission pour le nouveau workflow
        DB::statement("
            ALTER TABLE missions
            MODIFY COLUMN statut ENUM(
                'brouillon',
                'soumise',
                'en_revision',
                'validee_comptable',
                'rejetee_comptable',
                'approuvee_dg',
                'rejetee_dg',
                'validee_raf',
                'rejetee_raf',
                'ordre_emis',
                'en_cours',
                'terminee',
                'annulee'
            ) DEFAULT 'brouillon'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE users
            MODIFY COLUMN role ENUM('agent','chef_comptable','dg','agent_comptable','admin')
            DEFAULT 'agent'
        ");

        DB::statement("
            ALTER TABLE missions
            MODIFY COLUMN statut ENUM(
                'brouillon',
                'soumise',
                'en_revision',
                'validee_comptable',
                'rejetee_comptable',
                'approuvee_dg',
                'rejetee_dg',
                'ordre_emis',
                'en_cours',
                'terminee',
                'annulee'
            ) DEFAULT 'brouillon'
        ");
    }
};
