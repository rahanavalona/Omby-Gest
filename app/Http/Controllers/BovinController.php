<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bovin;
use App\Models\Exploitation;
use App\Models\Race;
use App\Http\Requests\StoreBovinRequest;

class BovinController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Bovin::with(['race', 'exploitation']);

        // Filtrer par exploitation
        if ($request->filled('id_exploitation')) {
            $query->where('id_exploitation', $request->id_exploitation);
        }

        // Filtrer par sexe
        if ($request->filled('sexe')) {
            $query->where('sexe', $request->sexe);
        }

        // Filtrer par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $bovins = $query->latest('id_bovin')
            ->paginate(10)
            ->withQueryString();

        $exploitations = \App\Models\Exploitation::orderBy('nom')->get();

        return view('bovins.index', compact('bovins', 'exploitations'));
    }
        

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $exploitations = Exploitation::where('actif',true)
                                    ->orderBy('nom')
                                    ->get();
        $races = Race::orderBy('nom')->get();
        $meres = Bovin::where('sexe','FEMELLE')
                    ->orderBy('numero_identification')
                    ->get();
        $peres = Bovin::where('sexe','MALE')
                    ->orderBy('numero_identification')
                    ->get();
        return view('bovins.create', compact('exploitations','races','meres','peres'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBovinRequest $request)
    {
        $donnes = $request->validated();
        Bovin::create($donnes);
        return redirect()
        ->route('bovins.index')
        ->with('success', 'Bovin créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $bovin = Bovin::with([
            'race',
            'exploitation'
       ])->findOrFail($id);
       return view('bovins.show', compact('bovin'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $bovin = Bovin::findOrFail($id);
        $exploitations = Exploitation::where('actif',true)
                                    ->orderBy('nom')
                                    ->get();
        $races = Race::orderBy('nom')->get();
        $meres = Bovin::where('sexe','FEMELLE')
                    ->where('id_bovin','!=',$bovin->id_bovin)
                    ->orderBy('numero_identification')
                    ->get();
        $peres = Bovin::where('sexe','MALE')
                    ->where('id_bovin','!=',$bovin->id_bovin)
                    ->orderBy('numero_identification')
                    ->get();
        return view('bovins.edit', compact('bovin',
                                        'exploitations',
                                        'races',
                                        'meres',
                                        'peres'));   
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreBovinRequest $request, string $id)
    {
        $bovin = Bovin::findOrFail($id);

        // Récupérer uniquement les données validées.
        $donnees = $request->validated();

        // Mettre à jour le bovin.
        $bovin->update($donnees);

        return redirect()
            ->route('bovins.index')
            ->with('success', 'Bovin modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $bovin = Bovin::findOrFail($id);

        $bovin->update([
            'statut' => 'DECEDE',
        ]);

        return redirect()
            ->route('bovins.index')
            ->with('success', 'Le bovin a été marqué comme décédé.');
    }
}
