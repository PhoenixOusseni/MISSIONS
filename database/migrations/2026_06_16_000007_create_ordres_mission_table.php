<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordres_mission', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_id')->unique()->constrained('missions');

            $table->string('numero_ordre', 50)->unique(); // ex: OM-2026-00042
            $table->foreignId('genere_par')->constrained('users'); // agent comptable
            $table->date('date_emission');
            $table->timestamp('date_impression')->nullable();
            $table->unsignedSmallInteger('nb_impressions')->default(0);

            // Snapshot HTML de l'ordre au moment de l'émission
            $table->longText('contenu_html')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordres_mission');
    }
};
