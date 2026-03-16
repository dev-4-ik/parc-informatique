<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reparation extends Model {
    protected $fillable = ['panne_id','date_envoi','reparateur','date_retour','prix_reparation'];
    protected $casts    = ['date_envoi' => 'date', 'date_retour' => 'date'];

    public function panne()  { return $this->belongsTo(Panne::class); }
    public function pieces() {
        return $this->belongsToMany(Piece::class, 'piece_reparation');
    }
}