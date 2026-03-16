@extends('layouts.app')
@section('title', 'Pannes')
@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Liste des Pannes</h1>
    <a href="{{ route('pannes.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
        + Signaler panne
    </a>
</div>

{{-- Recherche --}}
<x-alert />

<form method="GET" action="{{ route('pannes.index') }}" class="bg-white p-4 rounded-xl shadow mb-6 flex gap-4 items-center">
    <input type="text" name="search" placeholder="Rechercher par description ou n° série..."
           value="{{ request('search') }}" class="flex-1 px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition whitespace-nowrap">
        Rechercher
    </button>
</form>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Matériel</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse ($pannes as $panne)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-900">{{ $panne->materiel->numero_serie }}</div>
                        <div class="text-sm text-gray-500">{{ $panne->materiel->marque }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $panne->date_panne->format('d/m/Y') }}
                    </td>
                    <td class="px-6 py-4 max-w-md">
                        <p class="text-sm text-gray-900">{{ Str::limit($panne->description, 100) }}</p>
                        @if($panne->reparation)
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                Réparée
                            </span>
                        @else
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                En attente
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <form method="POST" action="{{ route('pannes.destroy', $panne) }}" class="inline"
                              onsubmit="return confirm('Supprimer cette panne ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="mt-2 text-lg">Aucune panne enregistrée</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    @if($pannes->hasPages())
        <div class="px-6 py-4 border-t bg-gray-50">
            {{ $pannes->appends(request()->query())->links() }}
        </div>
    @endif
</div>

@endsection
