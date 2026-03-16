<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emprunt extends Model
{
    protected $fillable = [
        'materiel_id', 'emprunteur', 'date_emprunt', 'date_retour'
    ];

    protected $casts = [
        'date_emprunt' => 'date',
        'date_retour' => 'date',
    ];

    public function materiel() { return $this->belongsTo(Materiel::class); }
}
