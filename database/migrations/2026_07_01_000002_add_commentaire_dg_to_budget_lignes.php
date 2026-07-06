<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('budget_lignes', function (Blueprint $table) {
            $table->text('commentaire_dg')->nullable()->after('montant_reel');
        });
    }

    public function down(): void
    {
        Schema::table('budget_lignes', function (Blueprint $table) {
            $table->dropColumn('commentaire_dg');
        });
    }
};
