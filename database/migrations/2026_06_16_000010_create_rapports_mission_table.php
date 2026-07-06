<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rapports_mission', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_id')->unique()->constrained('missions')->cascadeOnDelete();
            $table->foreignId('redige_par')->constrained('users');

            $table->date('date_soumission')->nullable();
            $table->text('observations')->nullable();
            $table->text('recommandations')->nullable();
            $table->text('difficultes_rencontrees')->nullable();
            $table->text('perspectives')->nullable();

            $table->enum('objectifs_atteints', ['totalement', 'partiellement', 'non_atteints'])->nullable();
            $table->enum('statut', ['brouillon', 'soumis', 'valide'])->default('brouillon');

            // Budget réel global (peut différer du prévisionnel)
            $table->decimal('budget_total_reel', 15, 2)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rapports_mission');
    }
};
