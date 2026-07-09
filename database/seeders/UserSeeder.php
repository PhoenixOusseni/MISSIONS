<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ── Comptes fixes (identifiants connus pour les tests) ─────────────────

        $fixes = [
            [
                'matricule'  => 'admin.systeme',
                'nom'        => 'ADMINISTRATEUR',
                'prenom'     => 'Système',
                'email'      => 'admin@auxfin.com',
                'role'       => 'admin',
                'poste'      => 'IT',
                'direction'  => 'Direction Générale',
                'telephone'  => '+226 67 18 60 63',
            ],
        ];

        foreach ($fixes as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                array_merge($data, [
                    'name'               => $data['prenom'] . ' ' . $data['nom'],
                    'password'           => Hash::make('password'),
                    'email_verified_at'  => now(),
                    'is_active'          => true,
                ])
            );
        }
    }
}
