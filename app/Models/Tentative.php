<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tentative extends Model
{
    protected $fillable = [
        'annale_id', 'realisee_le', 'duree_minutes', 'note',
        'confiance', 'points_forts', 'points_a_revoir',
    ];

    protected $casts = ['realisee_le' => 'date', 'note' => 'float'];

    public function annale()
    {
        return $this->belongsTo(Annale::class);
    }
}