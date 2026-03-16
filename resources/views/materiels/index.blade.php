@extends('layouts.app')
@section('title', 'Matériels')
@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Liste des Matériels</h1>
    <a href="{{ route('materiels.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        + Ajouter
    </a>
</div>

{{-- Filtres --}}
<form method="GET" class="bg-white p-4 rounded-xl shadow mb-6 flex gap-4">
    <input type="text" name="search" placeholder="Rechercher..."
           value="{{ request('search') }}"
           class="border rounded-lg px-3 py-2 flex-1">
    <select name="type" class="border rounded-lg px-3 py-2">
        <option value="">Tous les types</option>
        <option value="ordinateur" @selected(request('type')=='ordinateur')>Ordinateurs</option>
        <option value="ecran"      @selected(request('type')=='ecran')>Ecrans</option>
        <option value="imprimante" @selected(request('type')=='imprimante')>Imprimantes</option>
    </select>
    <button type="submit" class="bg-gray-100 px-4 py-2 rounded-lg hover:bg-gray-200">
        Filtrer
    </button>
</form>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b text-xs font-medium text-gray-500 uppercase">
            <tr>
                <th class="px-6 py-3 text-left">N° Série</th>
                <th class="px-6 py-3 text-left">Type</th>
                <th class="px-6 py-3 text-left">Marque</th>
                <th class="px-6 py-3 text-left">Affectation</th>
                <th class="px-6 py-3 text-left">Date Achat</th>
                <th class="px-6 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
        @forelse($materiels as $m)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-mono text-sm">{{ $m->numero_serie }}</td>
                <td class="px-6 py-4">
                    @php
                        $colors = ['ordinateur'=>'blue','ecran'=>'green','imprimante'=>'purple'];
                        $c = $colors[$m->type] ?? 'gray';
                    @endphp
                    <span class="px-2 py-1 rounded-full text-xs font-semibold
                          bg-{{ $c }}-100 text-{{ $c }}-800">
                        {{ ucfirst($m->type) }}
                    </span>
                </td>
                <td class="px-6 py-4">{{ $m->marque }}</td>
                <td class="px-6 py-4">{{ $m->lieu_affectation }}</td>
                <td class="px-6 py-4">{{ $m->date_achat->format('d/m/Y') }}</td>
                <td class="px-6 py-4 flex gap-3">
                    <a href="{{ route('materiels.edit', $m) }}"
                       class="text-blue-600 hover:underline text-sm">Modifier</a>
                    <form method="POST" action="{{ route('materiels.destroy', $m) }}"
                          onsubmit="return confirm('Confirmer la suppression ?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:underline text-sm">Supprimer</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-6 py-10 text-center text-gray-400">
                Aucun matériel trouvé
            </td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="px-6 py-4 border-t">{{ $materiels->links() }}</div>
</div>
@endsection