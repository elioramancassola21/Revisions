<?php

namespace App\Http\Controllers;

use App\Models\Fiche;
use App\Models\Matiere;

class LectureController extends Controller
{
    public function index()
    {
        $matieres = Matiere::has('fiches')
            ->with(['fiches', 'themes.fiches', 'themes.chapitres.fiches'])
            ->orderByRaw('date_epreuve is null')
            ->orderBy('date_epreuve')
            ->orderBy('nom')
            ->get();

        return view('lecture.index', compact('matieres'));
    }

    public function show(Fiche $fiche)
    {
        $fiche->load(['matiere', 'theme', 'chapitre', 'documents', 'annales.tentatives', 'blocs']);

        return view('lecture.show', compact('fiche'));
    }
}