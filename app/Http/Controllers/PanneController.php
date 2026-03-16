<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PanneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = \App\Models\Panne::with('materiel')->orderByDesc('date_panne');
        
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('description', 'like', '%'.$request->search.'%')
                  ->orWhereHas('materiel', fn($qm) => $qm->where('numero_serie', 'like', '%'.$request->search.'%'));
            });
        }
        
        $pannes = $query->paginate(15);
        
        return view('pannes.index', compact('pannes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $materiels = \App\Models\Materiel::all(['id', 'numero_serie', 'marque', 'type']);
        return view('pannes.create', compact('materiels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'materiel_id'  => 'required|exists:materiels,id',
            'date_panne'   => 'required|date',
            'description'  => 'required|string|max:1000',
        ]);
        
        \App\Models\Panne::create($validated);
        
        return redirect()->route('pannes.index')->with('success', 'Panne enregistrée avec succès.');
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
     * Remove the specified resource from storage.
     */
    public function destroy(\App\Models\Panne $panne)
    {
        $panne->delete();
        return redirect()->route('pannes.index')->with('success', 'Panne supprimée avec succès.');
    }
}
