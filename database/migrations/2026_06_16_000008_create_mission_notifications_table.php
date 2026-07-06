<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mission_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('mission_id')->nullable()->constrained('missions')->cascadeOnDelete();

            $table->string('titre', 200);
            $table->text('message');
            $table->enum('type', [
                'info',
                'validation_requise', // action attendue du destinataire
                'rejete',
                'approuve',
                'revision_requise',
                'ordre_disponible',
                'alerte',
            ])->default('info');

            $table->boolean('lu')->default(false);
            $table->timestamp('lu_at')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'lu']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mission_notifications');
    }
};
