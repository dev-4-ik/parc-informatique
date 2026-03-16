<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Materiel, Panne, Emprunt, Piece, Reparation};

class MaterielController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request){
        $query = Materiel::with(['pannes', 'emprunts']);
        if ($request->filled('type')) {
            $query->where('type', $request->type); 
            }
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('numero_serie', 'like', '%'.$request->search.'%')
                ->orWhere('marque',      'like', '%'.$request->search.'%');
                });
        }

        $materiels = $query->paginate(10);
        return view('materiels.index', compact('materiels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request){
        $validated = $request->validate([
            'numero_serie'     => 'required|unique:materiels',
            'type'             => 'required|in:ordinateur,ecran,imprimante',
            'marque'           => 'required|string|max:100',
            'date_achat'       => 'required|date',
            'prix_achat'       => 'nullable|numeric|min:0',
            'lieu_affectation' => 'required|string|max:100',
        ]);

        $materiel = Materiel::create($validated);

        match ($request->type) {
            'ordinateur' => $materiel->ordinateur()->create($request->only(['ram','processeur','cadence','disque_dur','carte_reseau'])),
            'ecran'      => $materiel->ecran()->create($request->only(['taille','type'])),
            'imprimante' => $materiel->imprimante()->create($request->only(['couleur','type','pages_par_min'])),
        };
        
        return redirect()->route('materiels.index')->with('success', 'Matériel ajouté avec succès');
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
    public function destroy(Materiel $materiel){
        $materiel->delete();
        return redirect()->route('materiels.index')->with('success', 'Matériel supprimé');
}
}
