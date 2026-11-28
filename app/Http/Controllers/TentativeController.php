<?php

namespace App\Http\Controllers;

use App\Models\Annale;
use App\Models\Tentative;
use Illuminate\Http\Request;

class TentativeController extends Controller
{
    public function store(Request $request, Annale $annale)
    {
        abort_unless($annale->faite, 403);

        $data = $request->validateWithBag('tentative', [
            'realisee_le'     => 'required|date|before_or_equal:today',
            'duree_minutes'   => 'nullable|integer|min:1|max:600',
            'note'            => 'nullable|numeric|min:0|max:20',
            'confiance'       => 'required|integer|between:1,5',
            'points_forts'    => 'nullable|string|max:2000',
            'points_a_revoir' => 'nullable|string|max:2000',
        ]);

        $annale->tentatives()->create($data);

        return back()->with('success', 'Tentative enregistrée.');
    }

    public function destroy(Tentative $tentative)
    {
        $tentative->delete();

        return back()->with('success', 'Tentative supprimée.');
    }
}