@extends('layouts.app')
@section('title', 'Statistiques')
@section('content')

<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">Statistiques & Analyses</h1>
    </div>

    <x-alert />

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-8 rounded-2xl text-white shadow-2xl">
            <h3 class="text-lg font-semibold mb-2">Matériels les plus souvent en panne</h3>
            <div class="space-y-3">
                @forelse($topPannes as $index => $materiel)
                    <div class="flex justify-between items-center p-3 bg-white/10 rounded-xl backdrop-blur-sm">
                        <div>
                            <div class="font-medium">{{ $materiel->numero_serie }}</div>
                            <div class="text-sm opacity-90">{{ $materiel->pannes_count }} panne(s)</div>
                        </div>
                        <div class="w-16 bg-white/20 rounded-full text-right pr-3 py-1">
                            {{ $materiel->pannes_count }}
                        </div>
                    </div>
                @empty
                    <p class="text-center py-8 opacity-75">Aucune donnée</p>
                @endforelse
            </div>
        </div>

        <div class="bg-gradient-to-r from-purple-500 to-purple-600 p-8 rounded-2xl text-white shadow-2xl">
            <h3 class="text-lg font-semibold mb-2">Pièces les plus utilisées</h3>
            <div class="space-y-3">
                @forelse($topPieces as $index => $piece)
                    <div class="flex justify-between items-center p-3 bg-white/10 rounded-xl backdrop-blur-sm">
                        <div>
                            <div class="font-medium">{{ $piece->nom_piece }}</div>
                            <div class="text-sm opacity-90">{{ $piece->reparations_count }} réparation(s)</div>
                        </div>
                        <div class="w-16 bg-white/20 rounded-full text-right pr-3 py-1">
                            {{ $piece->reparations_count }}
                        </div>
                    </div>
                @empty
                    <p class="text-center py-8 opacity-75">Aucune donnée</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-xl shadow">
            <h3 class="font-semibold text-gray-900 mb-2">Taux de panne par type</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span>Ordinateurs</span>
                    <span class="text-blue-600 font-medium">12%</span>
                </div>
                <div class="flex justify-between">
                    <span>Ecrans</span>
                    <span class="text-green-600 font-medium">5%</span>
                </div>
                <div class="flex justify-between">
                    <span>Imprimantes</span>
                    <span class="text-purple-600 font-medium">8%</span>
                </div>
            </div>
            <div class="mt-4 h-2 bg-gray-200 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-blue-500 to-green-500" style="width: 60%;"></div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow">
            <h3 class="font-semibold text-gray-900 mb-2">Coût moyen réparation</h3>
            <div class="text-3xl font-bold text-gray-900">€{{ number_format(rand(50, 250)/10, 1) }}</div>
            <div class="text-sm text-gray-500 mt-1">/ réparation</div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow">
            <h3 class="font-semibold text-gray-900 mb-2">Matériels empruntés</h3>
            <div class="text-3xl font-bold text-gray-900">{{ rand(2, 8) }}/15</div>
            <div class="text-sm text-gray-500 mt-1">actifs maintenant</div>
        </div>
    </div>
</div>

@endsection
