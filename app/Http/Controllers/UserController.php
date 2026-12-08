<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\BilanPersonnel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('nom')->orderBy('prenom')->get();
        return view('users.index', compact('users'));
    }

    public function show(User $user, BilanPersonnel $bilan)
    {
        $bilans = $bilan->pour($user);

        return view('users.show', compact('user', 'bilans'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'matricule' => 'required|string|max:20|unique:users,matricule',
            'nom'       => 'required|string|max:100',
            'prenom'    => 'required|string|max:100',
            'email'     => 'required|email|max:255|unique:users,email',
            'password'  => 'required|string|min:8|confirmed',
            'telephone' => 'nullable|string|max:20',
            'poste'     => 'nullable|string|max:150',
            'direction' => 'nullable|string|max:150',
            'role'      => ['required', Rule::in(['agent', 'chef_comptable', 'dg', 'agent_comptable', 'admin', 'rh'])],
            'is_active' => 'boolean',
        ]);

        $data['password']  = Hash::make($data['password']);
        $data['is_active'] = $request->boolean('is_active', true);

        User::create($data);

        return redirect()->route('users.index')
            ->with('success', "Compte de {$data['prenom']} {$data['nom']} créé avec succès.");
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'matricule' => ['required', 'string', 'max:20', Rule::unique('users', 'matricule')->ignore($user->id)],
            'nom'       => 'required|string|max:100',
            'prenom'    => 'required|string|max:100',
            'email'     => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password'  => 'nullable|string|min:8|confirmed',
            'telephone' => 'nullable|string|max:20',
            'poste'     => 'nullable|string|max:150',
            'direction' => 'nullable|string|max:150',
            'role'      => ['required', Rule::in(['agent', 'chef_comptable', 'dg', 'agent_comptable', 'admin', 'rh'])],
            'is_active' => 'boolean',
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $data['is_active'] = $request->boolean('is_active');

        $user->update($data);

        return redirect()->route('users.index')
            ->with('success', "Compte de {$user->nom_complet} mis à jour.");
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        if ($user->missionsDeposees()->exists() || $user->participations()->exists()) {
            return back()->with('error', 'Impossible de supprimer cet utilisateur : il est lié à des missions.');
        }

        $nom = $user->nom_complet;
        $user->delete();

        return redirect()->route('users.index')
            ->with('success', "Compte de {$nom} supprimé.");
    }

    public function toggle(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Vous ne pouvez pas désactiver votre propre compte.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        $statut = $user->is_active ? 'activé' : 'désactivé';
        return back()->with('success', "Compte de {$user->nom_complet} {$statut}.");
    }
}
