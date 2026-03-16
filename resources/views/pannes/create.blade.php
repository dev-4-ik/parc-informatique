@extends('layouts.app')
@section('title', 'Signaler une panne')
@section('content')

<div class="max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Signaler une panne</h1>
        <a href="{{ route('pannes.index') }}" class="text-gray-600 hover:text-gray-900">
            ← Retour
        </a>
    </div>

    <x-alert />

    <form method="POST" action="{{ route('pannes.store') }}" class="bg-white p-8 rounded-xl shadow-lg">
        @csrf

        <div class="mb-6">
            <label for="materiel_id" class="block text-sm font-medium text-gray-700 mb-2">
                Matériel *
            </label>
            <select name="materiel_id" id="materiel_id" required
                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('materiel_id') border-red-500 @enderror">
                <option value="">Sélectionner un matériel</option>
                @foreach($materiels as $m)
                    <option value="{{ $m->id }}" {{ old('materiel_id') == $m->id ? 'selected' : '' }}>
                        {{ $m->numero_serie }} - {{ $m->marque }} ({{ ucfirst($m->type) }})
                    </option>
                @endforeach
            </select>
            @error('materiel_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="date_panne" class="block text-sm font-medium text-gray-700 mb-2">
                Date de la panne *
            </label>
            <input type="date" name="date_panne" id="date_panne" value="{{ old('date_panne') }}"
                   required class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('date_panne') border-red-500 @enderror">
            @error('date_panne')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-8">
            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                Description de la panne *
            </label>
            <textarea name="description" id="description" rows="6" 
                      placeholder="Décrivez le problème rencontré..." 
                      class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
            @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex gap-4 justify-end">
            <a href="{{ route('pannes.index') }}" 
               class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                Annuler
            </a>
            <button type="submit" 
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                Enregistrer la panne
            </button>
        </div>
    </form>
</div>

@endsection
