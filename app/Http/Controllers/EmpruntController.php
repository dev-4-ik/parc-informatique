<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmpruntController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = \App\Models\Emprunt::with('materiel')->orderByDesc('date_emprunt');
        
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->whereNull('date_retour');
            } elseif ($request->status === 'termine') {
                $query->whereNotNull('date_retour');
            }
        }
        
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('emprunteur', 'like', '%'.$request->search.'%')
                  ->orWhereHas('materiel', fn($qm) => $qm->where('numero_serie', 'like', '%'.$request->search.'%'));
            });
        }
        
        $emprunts = $query->paginate(15);
        
        return view('emprunts.index', compact('emprunts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $materiels = \App\Models\Materiel::whereDoesntHave('emprunts', fn($q) => $q->whereNull('date_retour'))->get(['id', 'numero_serie', 'marque']);
        return view('emprunts.create', compact('materiels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'materiel_id'  => 'required|exists:materiels,id',
            'emprunteur'   => 'required|string|max:200',
            'date_emprunt' => 'required|date',
            'date_retour'  => 'nullable|date|after:date_emprunt',
        ]);
        
        \App\Models\Emprunt::create($validated);
        
        return redirect()->route('emprunts.index')->with('success', 'Emprunt enregistré.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Mark emprunt as returned.
     */
    public function retour(\App\Models\Emprunt $emprunt)
    {
        $emprunt->update(['date_retour' => now()]);
        return redirect()->route('emprunts.index')->with('success', 'Matériel marqué comme retourné.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(\App\Models\Emprunt $emprunt)
    {
        $emprunt->delete();
        return redirect()->route('emprunts.index')->with('success', 'Emprunt supprimé.');
    }
}
