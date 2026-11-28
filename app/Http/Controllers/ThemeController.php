<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use App\Models\Theme;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ThemeController extends Controller
{
    public function store(Request $request, Matiere $matiere)
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:100',
                      Rule::unique('themes', 'nom')->where('matiere_id', $matiere->id)],
        ]);
        $matiere->themes()->create($data);

        return back()->with('success', 'Thème ajouté.');
    }

    public function update(Request $request, Matiere $matiere, Theme $theme)
    {
        $data = $request->validateWithBag('theme_'.$theme->id, [
            'nom' => ['required', 'string', 'max:100',
                      Rule::unique('themes', 'nom')
                          ->where('matiere_id', $matiere->id)
                          ->ignore($theme->id)],
        ]);
        $theme->update($data);

        return back()->with('success', 'Thème renommé.');
    }

    public function destroy(Matiere $matiere, Theme $theme)
    {
        $theme->delete();

        return back()->with('success', 'Thème supprimé.');
    }
}