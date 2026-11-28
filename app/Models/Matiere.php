<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    protected $fillable = ['nom', 'couleur', 'date_epreuve'];

    protected $casts = ['date_epreuve' => 'date'];

    public function fiches()
    {
        return $this->hasMany(Fiche::class);
    }

    // Nombre de jours avant l'épreuve (négatif si elle est passée, null si pas de date)
    public function getJoursRestantsAttribute(): ?int
    {
        if (!$this->date_epreuve) {
            return null;
        }

        return (int) now()->startOfDay()->diffInDays($this->date_epreuve, false);
    }

    // Texte prêt à afficher
    public function getEcheanceAttribute(): ?string
    {
        $jours = $this->jours_restants;

        if ($jours === null)
            return null;
        if ($jours < 0)
            return 'épreuve passée';
        if ($jours === 0)
            return "aujourd'hui";
        if ($jours === 1)
            return 'demain';

        return "dans $jours jours";
    }

    public function themes()
    {
        return $this->hasMany(Theme::class);
    }

    public function annales()
    {
        return $this->hasMany(Annale::class)->orderByDesc('annee')->orderBy('titre');
    }

    public function tentatives()
    {
        return $this->hasManyThrough(Tentative::class, Annale::class);
    }
}