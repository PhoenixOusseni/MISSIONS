<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('objectifs_specifiques', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_id')->constrained('missions')->cascadeOnDelete();
            $table->text('description');
            $table->unsignedSmallInteger('ordre')->default(1);
            $table->timestamps();
        });

        Schema::create('resultats_attendus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_id')->constrained('missions')->cascadeOnDelete();
            $table->text('description');
            $table->unsignedSmallInteger('ordre')->default(1);
            $table->timestamps();
        });

        Schema::create('activites_mission', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_id')->constrained('missions')->cascadeOnDelete();
            $table->text('description');
            $table->unsignedSmallInteger('ordre')->default(1);
            $table->timestamps();
        });

        Schema::create('livrables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_id')->constrained('missions')->cascadeOnDelete();
            $table->text('description');
            $table->unsignedSmallInteger('ordre')->default(1);
            $table->enum('statut', ['attendu', 'soumis', 'valide'])->default('attendu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('livrables');
        Schema::dropIfExists('activites_mission');
        Schema::dropIfExists('resultats_attendus');
        Schema::dropIfExists('objectifs_specifiques');
    }
};
