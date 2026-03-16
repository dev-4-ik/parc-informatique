<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\{Materiel, Panne, Emprunt};

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_materiels'     => Materiel::count(),
            'total_pannes'        => Panne::count(),
            'materiels_empruntes' => Emprunt::whereNull('date_retour')->count(),
            'pannes_ce_mois'      => Panne::whereMonth('date_panne', now()->month)->count(),
        ];
        return view('dashboard', compact('stats'));
    }
}
