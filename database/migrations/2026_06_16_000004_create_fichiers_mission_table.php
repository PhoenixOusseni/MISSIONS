<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fichiers_mission', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_id')->constrained('missions')->cascadeOnDelete();

            $table->enum('type_fichier', ['tdr', 'budget', 'convention', 'rapport', 'autre']);
            $table->string('nom_original', 255);   // nom affiché à l'utilisateur
            $table->string('nom_stockage', 255);   // nom unique sur le disque
            $table->string('chemin', 500);
            $table->unsignedBigInteger('taille_octets')->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->unsignedSmallInteger('version')->default(1); // gestion des versions après révision

            $table->foreignId('uploaded_by')->constrained('users');

            $table->timestamps();

            // Index pour retrouver rapidement les fichiers d'un type par mission
            $table->index(['mission_id', 'type_fichier']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fichiers_mission');
    }
};
