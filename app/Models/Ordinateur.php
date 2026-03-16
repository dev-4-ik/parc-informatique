<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ordinateur extends Model
{
    public function materiel()   { return $this->belongsTo(Materiel::class); }
}
