<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MatiereController extends Controller
{
    public function index()
    {
        $matieres = Matiere::orderBy('nom')->with('fiches')->get();
        return view('matieres.index', compact('matieres'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:100|unique:matieres,nom',
            'couleur' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'date_epreuve' => 'nullable|date',
        ]);
        Matiere::create($data);

        return back()->with('success', 'Matière ajoutée.');
    }

    public function update(Request $request, Matiere $matiere)
    {
        $data = $request->validate([
            'nom' => [
                'required',
                'string',
                'max:100',
                Rule::unique('matieres', 'nom')->ignore($matiere->id)
            ],
            'couleur' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'date_epreuve' => 'nullable|date',
        ]);
        $matiere->update($data);

        return back()->with('success', 'Matière modifiée.');
    }

    public function destroy(Matiere $matiere)
    {
        $matiere->delete();

        return back()->with('success', 'Matière supprimée.');
    }
}
