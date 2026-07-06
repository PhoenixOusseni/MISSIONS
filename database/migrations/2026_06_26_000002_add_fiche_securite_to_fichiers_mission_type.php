<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE fichiers_mission MODIFY COLUMN type_fichier ENUM('tdr','budget','convention','rapport','autre','fiche_securite')");
    }

    public function down(): void
    {
        DB::statement("DELETE FROM fichiers_mission WHERE type_fichier = 'fiche_securite'");
        DB::statement("ALTER TABLE fichiers_mission MODIFY COLUMN type_fichier ENUM('tdr','budget','convention','rapport','autre')");
    }
};
