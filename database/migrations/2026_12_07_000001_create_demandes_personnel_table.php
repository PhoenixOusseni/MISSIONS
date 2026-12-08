<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demandes_personnel', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 30)->unique();
            $table->enum('type', ['conge', 'absence']);
            $table->enum('type_conge', [
                'annuel',
                'maladie',
                'maternite',
                'paternite',
                'exceptionnel',
                'sans_solde',
            ])->nullable();

            $table->date('date_debut');
            $table->date('date_fin');
            $table->time('heure_debut')->nullable();
            $table->time('heure_fin')->nullable();
            $table->text('motif');

            $table->enum('statut', ['brouillon', 'soumise', 'approuvee', 'rejetee'])->default('brouillon');
            $table->foreignId('demandeur_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('decideur_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('commentaire_decision')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();

            $table->index(['type', 'statut']);
            $table->index(['demandeur_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes_personnel');
    }
};
