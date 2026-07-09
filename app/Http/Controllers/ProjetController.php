<?php

namespace App\Http\Controllers;

use App\Models\Projet;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProjetController extends Controller
{
    public function index()
    {
        $projets = Projet::withCount('missions')->orderBy('nom')->get();
        return view('projets.index', compact('projets'));
    }

    public function create()
    {
        return view('projets.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code'        => 'required|string|max:30|unique:projets,code',
            'nom'         => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        Projet::create($data);

        return redirect()->route('projets.index')
            ->with('success', "Projet « {$data['nom']} » créé avec succès.");
    }

    public function edit(Projet $projet)
    {
        return view('projets.edit', compact('projet'));
    }

    public function update(Request $request, Projet $projet)
    {
        $data = $request->validate([
            'code'        => ['required', 'string', 'max:30', Rule::unique('projets', 'code')->ignore($projet->id)],
            'nom'         => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $projet->update($data);

        return redirect()->route('projets.index')
            ->with('success', "Projet « {$projet->nom} » mis à jour.");
    }

    public function destroy(Projet $projet)
    {
        if ($projet->missions()->exists()) {
            return back()->with('error', 'Impossible de supprimer ce projet : il est lié à des missions.');
        }

        $nom = $projet->nom;
        $projet->delete();

        return redirect()->route('projets.index')->with('success', "Projet « {$nom} » supprimé.");
    }
}
