<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mission_notifications', function (Blueprint $table) {
            $table->string('lien', 2048)->nullable()->after('message');
        });
    }

    public function down(): void
    {
        Schema::table('mission_notifications', function (Blueprint $table) {
            $table->dropColumn('lien');
        });
    }
};
