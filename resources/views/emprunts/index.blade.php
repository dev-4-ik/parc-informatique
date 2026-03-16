@extends('layouts.app')
@section('title', 'Emprunts')
@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Gestion des Emprunts</h1>
    <a href="{{ route('emprunts.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
        + Nouvel emprunt
    </a>
</div>

<x-alert />

{{-- Filtres --}}
<form method="GET" class="bg-white p-4 rounded-xl shadow mb-6 flex flex-wrap gap-4 items-end">
    <input type="text" name="search" placeholder="Rechercher emprunteur ou n° série..."
           value="{{ request('search') }}" class="flex-1 min-w-[250px] px-3 py-2 border rounded-lg">
    <select name="status" class="border rounded-lg px-3 py-2 min-w-[140px]">
        <option value="">Tous statuts</option>
        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Actifs</option>
        <option value="termine" {{ request('status') == 'termine' ? 'selected' : '' }}>Terminés</option>
    </select>
    <button type="submit" class="bg-gray-100 hover:bg-gray-200 px-6 py-2 rounded-lg transition">
        Filtrer
    </button>
    @if(request('search') || request('status'))
        <a href="{{ route('emprunts.index') }}" class="text-sm text-gray-500 underline">Effacer</a>
    @endif
</form>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Matériel</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Emprunteur</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Emprunté le</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Retour prévu</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse ($emprunts as $emprunt)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="font-medium">{{ $emprunt->materiel->numero_serie }}</div>
                        <div class="text-sm text-gray-500">{{ $emprunt->materiel->marque }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-900">{{ $emprunt->emprunteur }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $emprunt->date_emprunt->format('d/m/Y') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm {{ $emprunt->date_retour ? 'text-gray-900' : 'text-orange-600 font-medium' }}">
                        @if($emprunt->date_retour)
                            {{ $emprunt->date_retour->format('d/m/Y') }}
                        @else
                            En cours
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($emprunt->date_retour)
                            <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded-full">
                                Retourné
                            </span>
                        @else
                            <span class="px-2 py-1 text-xs font-semibold bg-orange-100 text-orange-800 rounded-full">
                                Emprunté
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 space-x-2">
                        @if(!$emprunt->date_retour)
                            <form method="POST" action="{{ route('emprunts.retour', $emprunt) }}" class="inline"
                                  onsubmit="return confirm('Marquer comme retourné aujourd'hui ?')">
                                @csrf @method('PATCH')
                                <button type="submit" class="text-green-600 hover:text-green-900 text-sm font-medium">
                                    Retourné
                                </button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('emprunts.destroy', $emprunt) }}" class="inline"
                              onsubmit="return confirm('Supprimer cet emprunt ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-medium">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Aucun emprunt en cours
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    @if($emprunts->hasPages())
        <div class="px-6 py-4 border-t bg-gray-50">
            {{ $emprunts->appends(request()->query())->links() }}
        </div>
    @endif
</div>

@endsection
