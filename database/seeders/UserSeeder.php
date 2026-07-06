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
                'matricule'  => 'AUX-ADMIN',
                'nom'        => 'ADMINISTRATEUR',
                'prenom'     => 'Système',
                'email'      => 'admin@auxfin.com',
                'role'       => 'admin',
                'poste'      => 'IT',
                'direction'  => 'Direction Générale',
                'telephone'  => '+226 67 18 60 63',
            ],
            [
                'matricule'  => 'AUX-DG001',
                'nom'        => 'DIASSO',
                'prenom'     => 'Serge',
                'email'      => 'ousseneoued@gmail.com',
                'role'       => 'dg',
                'poste'      => 'Directeur Général',
                'direction'  => 'Direction Générale',
                'telephone'  => '+226 70 00 00 01',
            ],
            [
                'matricule'  => 'AUX-CC001',
                'nom'        => 'BADOLO',
                'prenom'     => 'Florence',
                'email'      => 'florence.badolo@auxfin.com',
                'role'       => 'raf',
                'poste'      => 'Responsable Administratif et Financier',
                'direction'  => 'Direction Financière',
                'telephone'  => '+226 70 00 00 02',
            ],
            [
                'matricule'  => 'AUX-AC001',
                'nom'        => 'KOANDA',
                'prenom'     => 'Karim',
                'email'      => 'karim.koanda@auxfin.com',
                'role'       => 'agent_comptable',
                'poste'      => 'Agent Comptable',
                'direction'  => 'Direction Financière',
                'telephone'  => '+226 70 00 00 04',
            ],
            [
                'matricule'  => 'AUX-AG002',
                'nom'        => 'OUEDRAOGO',
                'prenom'     => 'Ousseni',
                'email'      => 'ousseni.ouedraogo@auxfin.com',
                'role'       => 'agent',
                'poste'      => 'IT Support',
                'direction'  => 'Direction Financière',
                'telephone'  => '+226 70 00 00 06',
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
