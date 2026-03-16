<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReparationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pannes = \App\Models\Panne::with('materiel')->whereDoesntHave('reparation')->get(['id', 'id', 'date_panne', 'description']);
        $pieces = \App\Models\Piece::all(['id', 'nom_piece']);
        return view('reparations.create', compact('pannes', 'pieces'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'panne_id'        => 'required|exists:pannes,id',
            'date_envoi'      => 'required|date',
            'reparateur'      => 'required|string|max:200',
            'date_retour'     => 'nullable|date|after:date_envoi',
            'prix_reparation' => 'nullable|numeric|min:0',
            'pieces'          => 'array',
            'pieces.*'        => 'exists:pieces,id',
        ]);
        
        $reparation = \App\Models\Reparation::create($validated);
        
        if ($request->filled('pieces')) {
            $reparation->pieces()->attach($request->pieces);
        }
        
        return redirect()->route('materiels.index')->with('success', 'Réparation créée avec succès.');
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
    public function destroy(string $id)
    {
        //
    }
}
