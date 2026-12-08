<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE users
            MODIFY COLUMN role ENUM('agent','chef_comptable','dg','agent_comptable','admin','raf','rh')
            DEFAULT 'agent'
        ");
    }

    public function down(): void
    {
        DB::statement("
            UPDATE users SET role = 'agent' WHERE role = 'rh'
        ");

        DB::statement("
            ALTER TABLE users
            MODIFY COLUMN role ENUM('agent','chef_comptable','dg','agent_comptable','admin','raf')
            DEFAULT 'agent'
        ");
    }
};
