<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materiel extends Model
{
    protected $fillable = [
        'numero_serie', 'type', 'marque', 'date_achat',
        'lieu_achat', 'prix_achat', 'contrat_maintenance',
        'duree_maintenance', 'lieu_affectation',
    ];

    protected $casts = [
        'date_achat'          => 'date',
        'contrat_maintenance' => 'boolean',
    ];

    public function ordinateur() { return $this->hasOne(Ordinateur::class); }
    public function ecran()      { return $this->hasOne(Ecran::class); }
    public function imprimante() { return $this->hasOne(Imprimante::class); }
    public function pannes()     { return $this->hasMany(Panne::class); }
    public function emprunts()   { return $this->hasMany(Emprunt::class); }

    public function getIsEmprunte(): bool {
        return $this->emprunts()->whereNull('date_retour')->exists();
    }
}