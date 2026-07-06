<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budget_lignes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_id')->constrained('missions')->cascadeOnDelete();

            $table->string('poste', 200);
            $table->enum('categorie', [
                'transport',
                'hebergement',
                'restauration',
                'perdiem',
                'communication',
                'materiel',
                'carburant',
                'autre',
            ])->nullable();

            $table->decimal('quantite', 10, 2)->default(1);
            $table->string('unite', 50)->nullable(); // ex: jours, km, nuitées, litres

            $table->decimal('cout_unitaire', 15, 2)->nullable();
            $table->decimal('montant_previsionnel', 15, 2);
            $table->decimal('montant_reel', 15, 2)->nullable(); // renseigné après mission

            $table->string('devise', 10)->default('XOF');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budget_lignes');
    }
};
