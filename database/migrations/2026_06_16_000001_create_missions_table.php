<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('missions', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 30)->unique()->nullable(); // MISS-2026-00001

            $table->string('titre', 255);
            $table->text('contexte')->nullable();
            $table->text('objectif_general')->nullable();
            $table->string('zone_intervention', 200)->nullable();
            $table->string('lieu_precis', 255)->nullable();

            $table->date('date_debut');
            $table->date('date_fin');
            // duree_jours calculée via accessor dans le model

            $table->enum('statut', [
                'brouillon',           // agent en cours de saisie
                'soumise',             // envoyée au chef comptable
                'en_revision',         // renvoyée à l'agent pour correction
                'validee_comptable',   // approuvée par chef comptable, en attente DG
                'rejetee_comptable',   // rejetée définitivement par chef comptable
                'approuvee_dg',        // approuvée par DG
                'rejetee_dg',          // rejetée par DG
                'ordre_emis',          // ordre de mission imprimé/émis
                'en_cours',            // mission démarrée
                'terminee',            // mission achevée
                'annulee',
            ])->default('brouillon');

            $table->enum('priorite', ['normale', 'urgente', 'tres_urgente'])->default('normale');

            // Acteurs du workflow
            $table->foreignId('demandeur_id')->constrained('users');
            $table->foreignId('validateur_comptable_id')->nullable()->constrained('users');
            $table->foreignId('approbateur_dg_id')->nullable()->constrained('users');
            $table->foreignId('agent_comptable_id')->nullable()->constrained('users');

            // Suivi des révisions
            $table->unsignedTinyInteger('nb_revisions')->default(0);

            $table->text('notes_internes')->nullable(); // notes privées chef comptable / DG

            // Horodatage du workflow
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('validated_comptable_at')->nullable();
            $table->timestamp('approved_dg_at')->nullable();
            $table->timestamp('ordre_emis_at')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('missions');
    }
};
