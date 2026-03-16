@extends('layouts.app')
@section('title', 'Nouvel emprunt')
@section('content')

<div class="max-w-lg mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Nouvel emprunt</h1>
        <a href="{{ route('emprunts.index') }}" class="text-gray-600 hover:text-gray-900">
            ← Emprunts
        </a>
    </div>

    <x-alert />

    <form method="POST" action="{{ route('emprunts.store') }}" class="bg-white p-8 rounded-xl shadow-lg space-y-6">
        @csrf

        <div>
            <label for="materiel_id" class="block text-sm font-medium text-gray-700 mb-2">
                Matériel disponible *
            </label>
            <select name="materiel_id" id="materiel_id" required
                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('materiel_id') border-red-500 @enderror">
                <option value="">Sélectionner matériel disponible</option>
                @foreach($materiels as $m)
                    <option value="{{ $m->id }}" {{ old('materiel_id') == $m->id ? 'selected' : '' }}>
                        {{ $m->numero_serie }} - {{ $m->marque }}
                    </option>
                @endforeach
            </select>
            @error('materiel_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="emprunteur" class="block text-sm font-medium text-gray-700 mb-2">
                Emprunteur *
            </label>
            <input type="text" name="emprunteur" id="emprunteur" value="{{ old('emprunteur') }}"
                   required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('emprunteur') border-red-500 @enderror">
            @error('emprunteur') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="date_emprunt" class="block text-sm font-medium text-gray-700 mb-2">
                    Date emprunt *
                </label>
                <input type="date" name="date_emprunt" id="date_emprunt" value="{{ old('date_emprunt', today()) }}"
                       required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('date_emprunt') border-red-500 @enderror">
                @error('date_emprunt') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="date_retour" class="block text-sm font-medium text-gray-700 mb-2">
                    Date retour prévue (optionnel)
                </label>
                <input type="date" name="date_retour" id="date_retour" value="{{ old('date_retour') }}"
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('date_retour') border-red-500 @enderror">
                @error('date_retour') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex gap-4 pt-4 border-t">
            <a href="{{ route('emprunts.index') }}" class="px-6 py-2 border text-gray-700 rounded-lg hover:bg-gray-50">
                Annuler
            </a>
            <button type="submit" class="bg-blue-600 text-white px-8 py-2 rounded-lg hover:bg-blue-700 font-medium transition">
                Enregistrer emprunt
            </button>
        </div>
    </form>
</div>

@endsection
