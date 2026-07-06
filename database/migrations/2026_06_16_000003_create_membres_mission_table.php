<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('membres_mission', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_id')->constrained('missions')->cascadeOnDelete();

            // Membre interne (utilisateur du système) OU externe (partenaire)
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nom_externe', 200)->nullable();       // si partenaire externe
            $table->string('structure_externe', 200)->nullable(); // ex: Coordonnateur GoLCoS

            $table->string('role_dans_mission', 150)->nullable(); // ex: Chef de mission
            $table->boolean('est_chef_mission')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('membres_mission');
    }
};
