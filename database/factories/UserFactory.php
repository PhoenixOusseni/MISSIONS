<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'matricule'          => strtoupper(fake()->bothify('AUX-####')),
            'nom'                => fake()->lastName(),
            'prenom'             => fake()->firstName(),
            'name'               => fake()->name(),
            'email'              => fake()->unique()->safeEmail(),
            'email_verified_at'  => now(),
            'password'           => static::$password ??= Hash::make('password'),
            'telephone'          => fake()->numerify('+226 ## ## ## ##'),
            'poste'              => fake()->jobTitle(),
            'direction'          => fake()->randomElement(['Direction Technique', 'Direction Financière', 'Direction des Programmes', 'Coordination GoLCoS']),
            'role'               => 'agent',
            'is_active'          => true,
            'remember_token'     => Str::random(10),
        ];
    }

    public function agent(): static
    {
        return $this->state(fn () => ['role' => 'agent']);
    }

    public function chefComptable(): static
    {
        return $this->state(fn () => ['role' => 'chef_comptable', 'poste' => 'Chef Comptable']);
    }

    public function dg(): static
    {
        return $this->state(fn () => ['role' => 'dg', 'poste' => 'Directeur Général']);
    }

    public function agentComptable(): static
    {
        return $this->state(fn () => ['role' => 'agent_comptable', 'poste' => 'Agent Comptable']);
    }

    public function admin(): static
    {
        return $this->state(fn () => ['role' => 'admin', 'poste' => 'Administrateur Système']);
    }

    public function rh(): static
    {
        return $this->state(fn () => ['role' => 'rh', 'poste' => 'Ressources Humaines']);
    }

    public function unverified(): static
    {
        return $this->state(fn () => ['email_verified_at' => null]);
    }
}
