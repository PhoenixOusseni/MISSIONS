<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workflow_validations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_id')->constrained('missions')->cascadeOnDelete();
            $table->foreignId('validateur_id')->constrained('users');

            $table->enum('etape', [
                'soumission',           // soumission initiale par l'agent
                'resoumission',         // resoumission après révision
                'validation_comptable', // décision du chef comptable
                'approbation_dg',       // décision du DG
                'emission_ordre',       // émission de l'ordre de mission
            ]);

            $table->enum('decision', [
                'soumis',
                'valide',
                'rejete',
                'renvoye_revision', // renvoie à l'agent pour correction sans rejet définitif
            ]);

            $table->text('commentaire')->nullable(); // motif obligatoire si rejet ou révision
            $table->timestamp('date_decision')->useCurrent();

            $table->timestamps();

            $table->index(['mission_id', 'etape']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workflow_validations');
    }
};
