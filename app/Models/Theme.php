<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// app/Models/Theme.php
class Theme extends Model
{
    protected $fillable = ['matiere_id', 'nom'];

    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }

    public function fiches()
    {
        return $this->hasMany(Fiche::class);
    }

    public function chapitres()
    {
        return $this->hasMany(Chapitre::class)->orderBy('id');
    }
}
