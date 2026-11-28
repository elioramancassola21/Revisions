<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bloc extends Model
{
    protected $fillable = [
        'fiche_id',
        'type',
        'titre',
        'contenu',
        'statut',
        'derniere_revision_at',
        'position',
    ];

    protected $casts = ['derniere_revision_at' => 'datetime'];

    protected $attributes = ['statut' => 'a_reviser'];
}
