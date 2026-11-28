<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\AnnalesController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\FicheController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\BlocController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ChapitreController;
use App\Http\Controllers\LectureController;
use App\Http\Controllers\TentativeController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('matieres', MatiereController::class);

Route::resource('matieres.fiches', FicheController::class)
    ->parameters(['fiches' => 'fiche']);

Route::patch('matieres/{matiere}/fiches/{fiche}/statut', [FicheController::class, 'statut'])
    ->name('matieres.fiches.statut');

Route::post('/fiches/{fiche}/blocs', [BlocController::class, 'store'])->name('blocs.store');
Route::put('/blocs/{bloc}', [BlocController::class, 'update'])->name('blocs.update');
Route::delete('/blocs/{bloc}', [BlocController::class, 'destroy'])->name('blocs.destroy');

Route::post('/fiches/{fiche}/documents', [DocumentController::class, 'store'])->name('documents.store');
Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

Route::post('/themes/{theme}/chapitres', [ChapitreController::class, 'store'])->name('chapitres.store');
Route::put('/chapitres/{chapitre}', [ChapitreController::class, 'update'])->name('chapitres.update');
Route::delete('/chapitres/{chapitre}', [ChapitreController::class, 'destroy'])->name('chapitres.destroy');

Route::patch('/blocs/{bloc}/monter', [BlocController::class, 'monter'])->name('blocs.monter');
Route::patch('/blocs/{bloc}/descendre', [BlocController::class, 'descendre'])->name('blocs.descendre');
Route::patch('/blocs/{bloc}/statut', [BlocController::class, 'statut'])->name('blocs.statut');

Route::get('/lecture', [LectureController::class, 'index'])->name('lecture.index');
Route::get('/lecture/{fiche}', [LectureController::class, 'show'])->name('lecture.show');

Route::resource('matieres.themes', ThemeController::class);

Route::resource('annales', AnnalesController::class)->parameters(['annales' => 'annale']);

Route::get('/annales/{annale}/sujet', [AnnalesController::class, 'sujet'])->name('annales.sujet');
Route::get('/annales/{annale}/correction', [AnnalesController::class, 'correction'])->name('annales.correction');
Route::patch('/annales/{annale}/faite', [AnnalesController::class, 'faite'])->name('annales.faite');
Route::patch('/annales/{annale}/refaire', [AnnalesController::class, 'refaire'])->name('annales.refaire');
Route::put('/annales/{annale}/fiches', [AnnalesController::class, 'fiches'])->name('annales.fiches');

Route::post('/annales/{annale}/tentatives', [TentativeController::class, 'store'])->name('tentatives.store');
Route::delete('/tentatives/{tentative}', [TentativeController::class, 'destroy'])->name('tentatives.destroy');

Route::get('/veille', [PageController::class, 'veille'])->name('veille');