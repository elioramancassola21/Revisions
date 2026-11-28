<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chapitre extends Model
{
    protected $fillable = ['theme_id', 'nom'];

    public function theme()
    {
        return $this->belongsTo(Theme::class);
    }

    public function fiches()
    {
        return $this->hasMany(Fiche::class);
    }
}
