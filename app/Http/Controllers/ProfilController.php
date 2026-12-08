<?php

namespace App\Http\Controllers;

use App\Services\BilanPersonnel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfilController extends Controller
{
    public function edit(BilanPersonnel $bilan)
    {
        $user = auth()->user();

        return view('profil.edit', [
            'user' => $user,
            'bilans' => $bilan->pour($user),
        ]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'nom'      => 'required|string|max:100',
            'prenom'   => 'required|string|max:100',
            'email'    => "required|email|unique:users,email,{$user->id}",
            'telephone'=> 'nullable|string|max:20',
            'avatar'   => 'nullable|image|max:2048',
            // Mot de passe optionnel
            'current_password'      => 'required_with:password',
            'password'              => ['nullable', 'confirmed', Password::min(8)],
        ]);

        $data = $request->only('nom', 'prenom', 'email', 'telephone', 'poste', 'direction');

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        if ($request->filled('password')) {
            if (! Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Mot de passe actuel incorrect.']);
            }
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', 'Profil mis à jour avec succès.');
    }
}
