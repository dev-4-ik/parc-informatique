<?php

use App\Http\Controllers\{
    DashboardController,
    MaterielController,
    PanneController,
    ReparationController,
    EmpruntController,
    StatistiqueController,
};
use Illuminate\Support\Facades\Route;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Matériels
Route::resource('materiels', MaterielController::class);

// Pannes
Route::resource('pannes', PanneController::class)->except(['edit', 'update']);

// Réparations
Route::resource('reparations', ReparationController::class);

// Emprunts
Route::resource('emprunts', EmpruntController::class);
Route::patch('emprunts/{emprunt}/retour', [EmpruntController::class, 'retour'])->name('emprunts.retour');

// Statistiques
Route::get('statistiques', [StatistiqueController::class, 'index'])->name('statistiques.index');
