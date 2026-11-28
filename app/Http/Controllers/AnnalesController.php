<?php

namespace App\Http\Controllers;

use App\Models\Annale;
use App\Models\Matiere;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AnnalesController extends Controller
{
    public function index()
    {
        $matieres = Matiere::with('annales.tentatives')->orderBy('nom')->get();

        return view('annales.index', compact('matieres'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'matiere_id' => 'required|exists:matieres,id',
            'titre'      => 'required|string|max:150',
            'annee'      => 'nullable|integer|min:2000|max:2100',
            'sujet'      => 'required|file|mimes:pdf|max:20480',
            'correction' => 'nullable|file|mimes:pdf|max:20480',
        ]);

        $annale = Annale::create([
            'matiere_id'   => $data['matiere_id'],
            'titre'        => $data['titre'],
            'annee'        => $data['annee'] ?? null,
            'sujet_nom'    => Str::limit($request->file('sujet')->getClientOriginalName(), 200, ''),
            'sujet_chemin' => $request->file('sujet')->store('annales', 'local'),
        ]);

        if ($request->hasFile('correction')) {
            $annale->update([
                'correction_nom'    => Str::limit($request->file('correction')->getClientOriginalName(), 200, ''),
                'correction_chemin' => $request->file('correction')->store('annales', 'local'),
            ]);
        }

        return redirect()->route('annales.show', $annale)->with('success', 'Annale ajoutée.');
    }

    public function show(Annale $annale)
    {
        $annale->load(['matiere', 'tentatives', 'fiches.theme']);
        $fichesMatiere = $annale->matiere->fiches()->with('theme')->orderBy('titre')->get();

        return view('annales.show', compact('annale', 'fichesMatiere'));
    }

    public function update(Request $request, Annale $annale)
    {
        $data = $request->validate([
            'titre'      => 'required|string|max:150',
            'annee'      => 'nullable|integer|min:2000|max:2100',
            'sujet'      => 'nullable|file|mimes:pdf|max:20480',
            'correction' => 'nullable|file|mimes:pdf|max:20480',
        ]);

        $annale->fill(['titre' => $data['titre'], 'annee' => $data['annee'] ?? null]);

        // Si un nouveau PDF est envoyé, il remplace l'ancien
        foreach (['sujet', 'correction'] as $type) {
            if ($request->hasFile($type)) {
                if ($annale->{$type.'_chemin'}) {
                    Storage::disk('local')->delete($annale->{$type.'_chemin'});
                }
                $annale->{$type.'_nom'} = Str::limit($request->file($type)->getClientOriginalName(), 200, '');
                $annale->{$type.'_chemin'} = $request->file($type)->store('annales', 'local');
            }
        }

        $annale->save();

        return back()->with('success', 'Annale modifiée.');
    }

    public function destroy(Annale $annale)
    {
        foreach (['sujet_chemin', 'correction_chemin'] as $colonne) {
            if ($annale->$colonne) {
                Storage::disk('local')->delete($annale->$colonne);
            }
        }
        $annale->delete();

        return redirect()->route('annales.index')->with('success', 'Annale supprimée.');
    }

    public function sujet(Annale $annale)
    {
        abort_unless(Storage::disk('local')->exists($annale->sujet_chemin), 404);

        return Storage::disk('local')->response($annale->sujet_chemin, $annale->sujet_nom);
    }

    public function correction(Annale $annale)
    {
        abort_unless($annale->faite, 403, "Marque d'abord l'annale comme faite.");
        abort_unless($annale->correction_chemin && Storage::disk('local')->exists($annale->correction_chemin), 404);

        return Storage::disk('local')->response($annale->correction_chemin, $annale->correction_nom);
    }

    public function faite(Annale $annale)
    {
        $annale->update(['faite' => true, 'faite_at' => now()]);

        return back()->with('success', 'Annale marquée comme faite : la correction est disponible.');
    }

    public function refaire(Annale $annale)
    {
        $annale->update(['faite' => false, 'faite_at' => null]);

        return back()->with('success', 'Annale remise à faire : la correction est de nouveau masquée.');
    }

    public function fiches(Request $request, Annale $annale)
    {
        $data = $request->validate([
            'fiches'   => 'nullable|array',
            'fiches.*' => [Rule::exists('fiches', 'id')->where('matiere_id', $annale->matiere_id)],
        ]);

        $annale->fiches()->sync($data['fiches'] ?? []);

        return back()->with('success', 'Fiches liées mises à jour.');
    }
}