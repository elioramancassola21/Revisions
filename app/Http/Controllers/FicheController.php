<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Matiere;
use App\Models\Fiche;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use App\Models\Chapitre;

class FicheController extends Controller
{
    public function index(Matiere $matiere)
    {
        $themes = $matiere->themes()->with(['fiches', 'chapitres.fiches'])->orderBy('nom')->get();
        $sansTheme = $matiere->fiches()->whereNull('theme_id')->orderBy('titre')->get();

        return view('fiches.index', compact('matiere', 'themes', 'sansTheme'));
    }

    public function store(Request $request, Matiere $matiere)
    {
        $data = $request->validate([
            'titre' => 'required|string|max:150',
            'theme_id' => ['nullable', Rule::exists('themes', 'id')->where('matiere_id', $matiere->id)],
            'chapitre_id' => [
                'nullable',
                Rule::exists('chapitres', 'id')
                    ->whereIn('theme_id', $matiere->themes()->pluck('id'))
            ],
        ]);

        // Un chapitre appartient à un thème : on aligne le thème de la fiche dessus
        if (!empty($data['chapitre_id'])) {
            $data['theme_id'] = Chapitre::find($data['chapitre_id'])->theme_id;
        }

        $fiche = $matiere->fiches()->create($data);

        return redirect()->route('matieres.fiches.show', [$matiere, $fiche])
            ->with('success', 'Fiche créée : ajoute maintenant son contenu.');

    }

    public function show(Matiere $matiere, Fiche $fiche)
    {
        $themes = $matiere->themes()->with('chapitres')->orderBy('nom')->get();
        $blocs = $fiche->blocs;
        $documents = $fiche->documents()->orderBy('id')->get();

        return view('fiches.show', compact('matiere', 'fiche', 'themes', 'blocs', 'documents'));
    }

    public function update(Request $request, Matiere $matiere, Fiche $fiche)
    {
        $data = $request->validate([
            'titre' => 'required|string|max:150',
            'theme_id' => ['nullable', Rule::exists('themes', 'id')->where('matiere_id', $matiere->id)],
        ]);

        if (!empty($data['chapitre_id'])) {
            $data['theme_id'] = Chapitre::find($data['chapitre_id'])->theme_id;
        }

        $fiche->update($data);

        return back()->with('success', 'Fiche modifiée.');
    }

    public function destroy(Matiere $matiere, Fiche $fiche)
    {
        foreach ($fiche->documents as $document) {
            Storage::disk('public')->delete($document->chemin);
        }
        $fiche->delete();

        return redirect()->route('matieres.fiches.index', $matiere)
            ->with('success', 'Fiche supprimée.');
    }
}
