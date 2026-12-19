<?php

namespace App\Http\Controllers;

use App\Services\DjangoApiService;
use Illuminate\Http\Request;

class CycleProductionController extends Controller
{
    protected DjangoApiService $api;

    public function __construct(DjangoApiService $api)
    {
        $this->api = $api;
    }

    public function index()
    {
        $response = $this->api->get('cycles-production/');

        if (!$response->successful()) {
            abort(502, 'Impossible de récupérer les cycles de production.');
        }

        $data = $response->json();

        $cycles = collect($data['results'] ?? $data ?? [])
            ->map(fn ($item) => (object) $item);

        return view('cycles_production.index', compact('cycles'));
    }

    public function create()
    {
        $response = $this->api->get('campagnes/');

        if (!$response->successful()) {
            abort(502, 'Impossible de récupérer les campagnes.');
        }

        $data = $response->json();

        $campagnes = collect($data['results'] ?? $data ?? [])
            ->map(fn ($item) => (object) $item);

        return view('cycles_production.create', compact('campagnes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_campagne' => ['required', 'integer'],
            'nom' => ['required', 'string', 'max:150'],
            'type_production' => [
                'required',
                'in:LAIT,REPRODUCTION,ENGRAISSEMENT,ELEVAGE,AUTRE'
            ],
            'description' => ['nullable', 'string'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
            'statut' => ['required', 'in:PLANIFIEE,EN_COURS,TERMINEE,ANNULEE'],
        ]);

        $response = $this->api->post('cycles-production/', $validated);

        if ($response->successful()) {
            return redirect()
                ->route('cycles-production.index')
                ->with('success', 'Cycle de production créé avec succès.');
        }

        if (in_array($response->status(), [400, 403, 422])) {
            return back()
                ->withErrors($response->json() ?? ['error' => 'Données invalides.'])
                ->withInput();
        }

        abort(502, 'Erreur lors de la création du cycle.');
    }

    public function show(string $id)
    {
        $response = $this->api->get("cycles-production/{$id}/");

        if (!$response->successful()) {
            abort($response->status() === 404 ? 404 : 502);
        }

        $cycle = (object) $response->json();

        return view('cycles_production.show', compact('cycle'));
    }

    public function edit(string $id)
    {
        $cycleResponse = $this->api->get("cycles-production/{$id}/");
        $campagnesResponse = $this->api->get('campagnes/');

        if (!$cycleResponse->successful() || !$campagnesResponse->successful()) {
            abort(502, 'Impossible de charger les données du cycle.');
        }

        $cycle = (object) $cycleResponse->json();

        $data = $campagnesResponse->json();
        $campagnes = collect($data['results'] ?? $data ?? [])
            ->map(fn ($item) => (object) $item);

        return view('cycles_production.edit', compact('cycle', 'campagnes'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'id_campagne' => ['required', 'integer'],
            'nom' => ['required', 'string', 'max:150'],
            'type_production' => [
                'required',
                'in:LAIT,REPRODUCTION,ENGRAISSEMENT,ELEVAGE,AUTRE'
            ],
            'description' => ['nullable', 'string'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
            'statut' => ['required', 'in:PLANIFIEE,EN_COURS,TERMINEE,ANNULEE'],
        ]);

        $response = $this->api->put("cycles-production/{$id}/", $validated);

        if ($response->successful()) {
            return redirect()
                ->route('cycles-production.index')
                ->with('success', 'Cycle de production modifié avec succès.');
        }

        if (in_array($response->status(), [400, 403, 422])) {
            return back()
                ->withErrors($response->json() ?? ['error' => 'Données invalides.'])
                ->withInput();
        }

        abort(502, 'Erreur lors de la modification du cycle.');
    }

    public function destroy(string $id)
    {
        $response = $this->api->delete("cycles-production/{$id}/");

        if ($response->successful() || $response->status() === 204) {
            return redirect()
                ->route('cycles-production.index')
                ->with('success', 'Cycle supprimé avec succès.');
        }

        if (in_array($response->status(), [400, 403, 409, 422])) {
            return back()->with(
                'error',
                'Impossible de supprimer ce cycle : il est peut-être lié à des opérations financières.'
            );
        }

        abort($response->status() === 404 ? 404 : 502);
    }
}