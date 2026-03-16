<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Piece extends Model {
    protected $fillable = ['nom_piece'];

    public function reparations() {
        return $this->belongsToMany(Reparation::class, 'piece_reparation');
    }
}
