<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'matricule')) {
                $table->string('matricule', 20)->unique()->nullable()->after('id');
            }
            if (! Schema::hasColumn('users', 'nom')) {
                $table->string('nom', 100)->default('')->after('matricule');
            }
            if (! Schema::hasColumn('users', 'prenom')) {
                $table->string('prenom', 100)->default('')->after('nom');
            }
            if (! Schema::hasColumn('users', 'telephone')) {
                $table->string('telephone', 20)->nullable()->after('email');
            }
            if (! Schema::hasColumn('users', 'poste')) {
                $table->string('poste', 150)->nullable()->after('telephone');
            }
            if (! Schema::hasColumn('users', 'direction')) {
                $table->string('direction', 150)->nullable()->after('poste');
            }
            if (! Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['agent', 'chef_comptable', 'dg', 'agent_comptable', 'admin'])
                      ->default('agent')->after('direction');
            }
            if (! Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role');
            }
            if (! Schema::hasColumn('users', 'avatar')) {
                $table->string('avatar', 255)->nullable()->after('is_active');
            }
        });

        // Initialise nom/prenom depuis name pour les enregistrements existants
        if (Schema::hasColumn('users', 'name')) {
            DB::statement("
                UPDATE users
                SET nom    = COALESCE(NULLIF(TRIM(SUBSTRING_INDEX(name, ' ', -1)), ''), name),
                    prenom = COALESCE(NULLIF(TRIM(SUBSTRING_INDEX(name, ' ', 1)), ''), name)
                WHERE (nom = '' OR nom IS NULL)
            ");
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = ['matricule', 'nom', 'prenom', 'telephone', 'poste', 'direction', 'role', 'is_active', 'avatar'];
            $existing = array_filter($columns, fn ($col) => Schema::hasColumn('users', $col));

            if ($existing) {
                $table->dropColumn(array_values($existing));
            }
        });
    }
};
