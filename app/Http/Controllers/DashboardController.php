<?php

namespace App\Http\Controllers;

use App\Models\Fiche;
use App\Models\Matiere;
use App\Models\Annale;
use App\Models\Tentative;

class DashboardController extends Controller
{
    public function index()
    {
        $compteurs = Fiche::selectRaw('statut, count(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        $matieres = Matiere::withCount([
            'fiches',
            'fiches as maitrisees_count' => fn($q) => $q->where('statut', 'maitrisee'),
            'fiches as en_cours_count' => fn($q) => $q->where('statut', 'en_cours'),
            'annales',
            'annales as annales_faites_count' => fn($q) => $q->where('faite', true),
        ])
            ->withAvg('tentatives as note_moyenne', 'note')
            ->withAvg('tentatives as confiance_moyenne', 'confiance')
            ->orderByRaw('date_epreuve is null')
            ->orderBy('date_epreuve')
            ->orderBy('nom')
            ->get();

        $aReviser = Fiche::with('matiere')
            ->join('matieres', 'matieres.id', '=', 'fiches.matiere_id')
            ->select('fiches.*')
            ->where('fiches.statut', 'a_reviser')
            ->orderByRaw('matieres.date_epreuve is null')
            ->orderBy('matieres.date_epreuve')
            ->orderBy('fiches.derniere_revision_at')
            ->limit(5)
            ->get();

        $recentes = Fiche::with('matiere')
            ->whereNotNull('derniere_revision_at')
            ->orderByDesc('derniere_revision_at')
            ->limit(5)
            ->get();

        // Annales
        $annalesTotal = Annale::count();
        $annalesFaites = Annale::where('faite', true)->count();
        $nbTentatives = Tentative::count();

        $annalesAFaire = Annale::with(['matiere', 'tentatives'])
            ->join('matieres', 'matieres.id', '=', 'annales.matiere_id')
            ->select('annales.*')
            ->where('annales.faite', false)
            ->orderByRaw('matieres.date_epreuve is null')
            ->orderBy('matieres.date_epreuve')
            ->orderByDesc('annales.annee')
            ->limit(5)
            ->get();

        $tentatives = Tentative::with('annale')
            ->orderByDesc('realisee_le')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'compteurs',
            'matieres',
            'aReviser',
            'recentes',
            'annalesTotal',
            'annalesFaites',
            'nbTentatives',
            'annalesAFaire',
            'tentatives'
        ));
    }
}