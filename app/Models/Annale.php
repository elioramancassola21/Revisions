<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Annale extends Model
{
    const STATUTS = [
        'a_faire'   => 'À faire',
        'a_refaire' => 'À refaire',
        'faite'     => 'Faite',
    ];

    protected $fillable = [
        'matiere_id', 'titre', 'annee',
        'sujet_nom', 'sujet_chemin', 'correction_nom', 'correction_chemin',
        'faite', 'faite_at',
    ];

    protected $casts = ['faite' => 'boolean', 'faite_at' => 'datetime'];

    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }

    public function tentatives()
    {
        return $this->hasMany(Tentative::class)->orderByDesc('realisee_le')->orderByDesc('id');
    }

    public function fiches()
    {
        return $this->belongsToMany(Fiche::class);
    }

    // $annale->statut : 'a_faire', 'a_refaire' ou 'faite'
    public function getStatutAttribute(): string
    {
        if ($this->faite) {
            return 'faite';
        }

        return $this->tentatives->isNotEmpty() ? 'a_refaire' : 'a_faire';
    }
}