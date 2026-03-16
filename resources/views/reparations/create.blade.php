@extends('layouts.app')
@section('title', 'Nouvelle réparation')
@section('content')

<div class="max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Nouvelle réparation</h1>
        <a href="{{ route('materiels.index') }}" class="text-gray-600 hover:text-gray-900">
            ← Matériels
        </a>
    </div>

    <x-alert />

    <form method="POST" action="{{ route('reparations.store') }}" class="bg-white p-8 rounded-xl shadow-lg space-y-6">
        @csrf

        <div>
            <label for="panne_id" class="block text-sm font-medium text-gray-700 mb-2">
                Panne à réparer *
            </label>
            <select name="panne_id" id="panne_id" required
                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('panne_id') border-red-500 @enderror">
                <option value="">Sélectionner une panne</option>
                @foreach($pannes as $panne)
                    <option value="{{ $panne->id }}" {{ old('panne_id') == $panne->id ? 'selected' : '' }}>
                        {{ $panne->date_panne->format('d/m/Y') }} - {{ $panne->materiel->numero_serie }}
                        ({{ Str::limit($panne->description, 50) }})
                    </option>
                @endforeach
            </select>
            @error('panne_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="date_envoi" class="block text-sm font-medium text-gray-700 mb-2">
                    Date envoi réparation *
                </label>
                <input type="date" name="date_envoi" id="date_envoi" value="{{ old('date_envoi') }}"
                       required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('date_envoi') border-red-500 @enderror">
                @error('date_envoi') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="date_retour" class="block text-sm font-medium text-gray-700 mb-2">
                    Date retour (optionnel)
                </label>
                <input type="date" name="date_retour" id="date_retour" value="{{ old('date_retour') }}"
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('date_retour') border-red-500 @enderror">
                @error('date_retour') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="reparateur" class="block text-sm font-medium text-gray-700 mb-2">
                Réparateur / Prestataire *
            </label>
            <input type="text" name="reparateur" id="reparateur" value="{{ old('reparateur') }}"
                   placeholder="Nom du technicien ou société..."
                   required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('reparateur') border-red-500 @enderror">
            @error('reparateur') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="prix_reparation" class="block text-sm font-medium text-gray-700 mb-2">
                Coût réparation (€)
            </label>
            <input type="number" name="prix_reparation" id="prix_reparation" step="0.01" min="0"
                   value="{{ old('prix_reparation') }}" placeholder="0.00"
                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('prix_reparation') border-red-500 @enderror">
            @error('prix_reparation') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
                Pièces utilisées
            </label>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 max-h-48 overflow-y-auto p-3 border rounded-lg bg-gray-50">
                @foreach($pieces as $piece)
                    <label class="flex items-center p-2 hover:bg-white rounded cursor-pointer">
                        <input type="checkbox" name="pieces[]" value="{{ $piece->id }}"
                               {{ in_array($piece->id, old('pieces', [])) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600 h-4 w-4 focus:ring-blue-500">
                        <span class="ml-2 text-sm">{{ $piece->nom_piece }}</span>
                    </label>
                @endforeach
            </div>
            @error('pieces') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-4 pt-4 border-t">
            <a href="{{ route('materiels.index') }}" class="px-6 py-2 border text-gray-700 rounded-lg hover:bg-gray-50 transition">
                Annuler
            </a>
            <button type="submit" class="bg-green-600 text-white px-8 py-2 rounded-lg hover:bg-green-700 transition font-medium">
                Créer réparation
            </button>
        </div>
    </form>
</div>

@endsection
