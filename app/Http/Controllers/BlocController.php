<?php

namespace App\Http\Controllers;

use App\Models\Bloc;
use App\Models\Fiche;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BlocController extends Controller
{
    public function store(Request $request, Fiche $fiche)
    {
        $type = (string) $request->input('type');

        // Le titre est obligatoire pour une définition ou une notion, facultatif pour un texte
        $data = $request->validateWithBag('nouveau_'.$type, [
            'type'    => 'required|in:texte,definition,notion',
            'titre'   => [Rule::requiredIf($type !== 'texte'), 'nullable', 'string', 'max:150'],
            'contenu' => 'required|string',
        ]);

        $data['titre'] = $data['titre'] ?? '';
        $data['position'] = (Bloc::where('fiche_id', $fiche->id)->max('position') ?? 0) + 1;

        $bloc = $fiche->blocs()->create($data);

        $messages = [
            'texte'      => 'Texte ajouté.',
            'definition' => 'Définition ajoutée.',
            'notion'     => 'Notion ajoutée.',
        ];

        return back()->with('success', $messages[$data['type']])
            ->withFragment('bloc-'.$bloc->id);
    }

    public function update(Request $request, Bloc $bloc)
    {
        $data = $request->validateWithBag('bloc_'.$bloc->id, [
            'titre'   => [Rule::requiredIf($bloc->type !== 'texte'), 'nullable', 'string', 'max:150'],
            'contenu' => 'required|string',
        ]);

        $data['titre'] = $data['titre'] ?? '';
        $bloc->update($data);

        return back()->with('success', 'Modifié.')->withFragment('bloc-'.$bloc->id);
    }

    public function destroy(Bloc $bloc)
    {
        $bloc->delete();

        return back()->with('success', 'Supprimé.');
    }

    public function statut(Request $request, Bloc $bloc)
    {
        $data = $request->validate([
            'statut' => 'required|in:a_reviser,en_cours,maitrisee',
        ]);

        $bloc->update([
            'statut' => $data['statut'],
            'derniere_revision_at' => now(),
        ]);

        return back()->with('success', 'Statut mis à jour.')->withFragment('bloc-'.$bloc->id);
    }

    public function monter(Bloc $bloc)
    {
        return $this->echanger($bloc, 'haut');
    }

    public function descendre(Bloc $bloc)
    {
        return $this->echanger($bloc, 'bas');
    }

    // Échange la position du bloc avec celle de son voisin du dessus ou du dessous
    private function echanger(Bloc $bloc, string $sens)
    {
        $voisin = Bloc::where('fiche_id', $bloc->fiche_id)
            ->when(
                $sens === 'haut',
                fn ($q) => $q->where('position', '<', $bloc->position)->orderByDesc('position'),
                fn ($q) => $q->where('position', '>', $bloc->position)->orderBy('position')
            )
            ->first();

        if ($voisin) {
            [$bloc->position, $voisin->position] = [$voisin->position, $bloc->position];
            $bloc->save();
            $voisin->save();
        }

        return back()->withFragment('bloc-'.$bloc->id);
    }
}