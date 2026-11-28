<?php

namespace App\Http\Controllers;

use App\Models\Chapitre;
use App\Models\Theme;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ChapitreController extends Controller
{
    public function store(Request $request, Theme $theme)
    {
        $data = $request->validateWithBag('nouveau_chapitre_'.$theme->id, [
            'nom' => ['required', 'string', 'max:100',
                      Rule::unique('chapitres', 'nom')->where('theme_id', $theme->id)],
        ]);
        $theme->chapitres()->create($data);

        return back()->with('success', 'Chapitre ajouté.');
    }

    public function update(Request $request, Chapitre $chapitre)
    {
        $data = $request->validateWithBag('chapitre_'.$chapitre->id, [
            'nom' => ['required', 'string', 'max:100',
                      Rule::unique('chapitres', 'nom')
                          ->where('theme_id', $chapitre->theme_id)
                          ->ignore($chapitre->id)],
        ]);
        $chapitre->update($data);

        return back()->with('success', 'Chapitre renommé.');
    }

    public function destroy(Chapitre $chapitre)
    {
        $chapitre->delete();

        return back()->with('success', 'Chapitre supprimé.');
    }
}