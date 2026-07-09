<?php

namespace Database\Seeders;

use App\Models\Projet;
use Illuminate\Database\Seeder;

class ProjetSeeder extends Seeder
{
    public function run(): void
    {
        $projets = [
            ['code' => 'HACA', 'nom' => 'HACA'],
            ['code' => 'CARROPS', 'nom' => 'CARROPS'],
            ['code' => 'CFAY', 'nom' => 'CFAY'],
        ];

        foreach ($projets as $data) {
            Projet::updateOrCreate(['code' => $data['code']], $data);
        }
    }
}
