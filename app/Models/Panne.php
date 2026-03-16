<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Panne extends Model {
    protected $fillable = ['materiel_id', 'date_panne', 'description'];
    protected $casts    = ['date_panne' => 'date'];

    public function materiel()   { return $this->belongsTo(Materiel::class); }
    public function reparation() { return $this->hasOne(Reparation::class); }
}
