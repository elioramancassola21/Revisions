<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fiche extends Model
{
    const STATUTS = [
        'a_reviser' => 'À réviser',
        'en_cours' => 'En cours',
        'maitrisee' => 'Maîtrisée',
    ];

    protected $attributes = ['statut' => 'a_reviser'];

    protected $fillable = ['matiere_id', 'titre', 'contenu', 'statut', 'derniere_revision_at', 'theme_id', 'chapitre_id'];

    protected $casts = ['derniere_revision_at' => 'datetime'];

    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }

    public function theme()
    {
        return $this->belongsTo(Theme::class);
    }

    public function blocs()
    {
        return $this->hasMany(Bloc::class)->orderBy('position')->orderBy('id');
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function chapitre()
    {
        return $this->belongsTo(Chapitre::class);
    }

    public function annales()
    {
        return $this->belongsToMany(Annale::class);
    }
}