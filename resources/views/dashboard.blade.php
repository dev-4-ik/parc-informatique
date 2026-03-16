@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

<h1 class="text-3xl font-bold text-gray-800 mb-8">Tableau de Bord</h1>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-blue-500">
        <p class="text-gray-500 text-sm">Total Matériels</p>
        <p class="text-3xl font-bold text-blue-600">{{ $stats['total_materiels'] }}</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-red-500">
        <p class="text-gray-500 text-sm">Total Pannes</p>
        <p class="text-3xl font-bold text-red-600">{{ $stats['total_pannes'] }}</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-yellow-500">
        <p class="text-gray-500 text-sm">Matériels Empruntés</p>
        <p class="text-3xl font-bold text-yellow-600">{{ $stats['materiels_empruntes'] }}</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6 border-l-4 border-green-500">
        <p class="text-gray-500 text-sm">Pannes ce Mois</p>
        <p class="text-3xl font-bold text-green-600">{{ $stats['pannes_ce_mois'] }}</p>
    </div>

</div>
@endsection