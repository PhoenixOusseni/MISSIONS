<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ordres_mission', function (Blueprint $table) {
            $table->string('numero_vehicule')->nullable()->after('date_emission');
            $table->string('chauffeur')->nullable()->after('numero_vehicule');
            $table->json('equipe')->nullable()->after('chauffeur'); // [{nom, prenom, poste}]
        });
    }

    public function down(): void
    {
        Schema::table('ordres_mission', function (Blueprint $table) {
            $table->dropColumn(['numero_vehicule', 'chauffeur', 'equipe']);
        });
    }
};
