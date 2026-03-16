<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Materiel, Piece};

class StatistiqueController extends Controller
{
    public function index()
{
    $topPannes = Materiel::withCount('pannes')->orderByDesc('pannes_count')->limit(5)->get();

    $topPieces = Piece::withCount('reparations')->orderByDesc('reparations_count')->limit(5)->get();

    return view('statistiques.index', compact('topPannes', 'topPieces'));
}
}
