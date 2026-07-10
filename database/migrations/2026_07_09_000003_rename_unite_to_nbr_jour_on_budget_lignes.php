<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE budget_lignes CHANGE unite nbr_jour VARCHAR(50) NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE budget_lignes CHANGE nbr_jour unite VARCHAR(50) NULL');
    }
};
