<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notes_frais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mission_id')->unique()->constrained('missions')->cascadeOnDelete();
            $table->foreignId('creee_par')->constrained('users');
            $table->date('date_note');
            $table->decimal('avance_recue', 12, 2)->default(0);
            $table->date('justifie_le')->nullable();
            $table->date('reversement_fait_le')->nullable();
            $table->timestamps();
        });

        Schema::create('notes_frais_lignes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('note_frais_id')->constrained('notes_frais')->cascadeOnDelete();
            $table->foreignId('budget_ligne_id')->nullable()->constrained('budget_lignes')->nullOnDelete();
            $table->string('libelle');
            $table->decimal('montant', 12, 2)->nullable();
            $table->string('type_piece_justificative')->nullable();
            $table->text('observation')->nullable();
            $table->unsignedSmallInteger('ordre')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notes_frais_lignes');
        Schema::dropIfExists('notes_frais');
    }
};
