<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('missions', function (Blueprint $table) {
            $table->string('lien_tdr')->nullable()->after('statut');
            $table->string('lien_budget')->nullable()->after('lien_tdr');
            $table->string('lien_fiche_securite')->nullable()->after('lien_budget');
        });
    }

    public function down(): void
    {
        Schema::table('missions', function (Blueprint $table) {
            $table->dropColumn(['lien_tdr', 'lien_budget', 'lien_fiche_securite']);
        });
    }
};
