<?php

namespace App\Http\Controllers;

use App\Services\DjangoApiService;
use Illuminate\Http\Request;

class CampagneController extends Controller
{
    protected DjangoApiService $api;

    public function __construct(DjangoApiService $api)
    {
        $this->api = $api;
    }

    public function index()
    {
        $response = $this->api->get('campagnes/');

        if (!$response->successful()) {
            abort(502, 'Impossible de récupérer les campagnes.');
        }

        $data = $response->json();

        $campagnes = collect($data['results'] ?? $data ?? [])
            ->map(fn ($item) => (object) $item);

        return view('campagnes.index', compact('campagnes'));
    }

    public function create()
    {
        return view('campagnes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'objectif' => ['nullable', 'string'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
            'statut' => ['required', 'in:PLANIFIEE,EN_COURS,TERMINEE,ANNULEE'],
        ]);

        $response = $this->api->post('campagnes/', $validated);

        if ($response->successful()) {
            return redirect()
                ->route('campagnes.index')
                ->with('success', 'Campagne créée avec succès.');
        }

        if (in_array($response->status(), [400, 403, 422])) {
            return back()
                ->withErrors($response->json() ?? ['error' => 'Données invalides.'])
                ->withInput();
        }

        abort(502, 'Erreur lors de la création de la campagne.');
    }

    public function show(string $id)
    {
        $response = $this->api->get("campagnes/{$id}/");

        if (!$response->successful()) {
            abort($response->status() === 404 ? 404 : 502);
        }

        $campagne = (object) $response->json();

        return view('campagnes.show', compact('campagne'));
    }

    public function edit(string $id)
    {
        $response = $this->api->get("campagnes/{$id}/");

        if (!$response->successful()) {
            abort($response->status() === 404 ? 404 : 502);
        }

        $campagne = (object) $response->json();

        return view('campagnes.edit', compact('campagne'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'objectif' => ['nullable', 'string'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
            'statut' => ['required', 'in:PLANIFIEE,EN_COURS,TERMINEE,ANNULEE'],
        ]);

        $response = $this->api->put("campagnes/{$id}/", $validated);

        if ($response->successful()) {
            return redirect()
                ->route('campagnes.index')
                ->with('success', 'Campagne modifiée avec succès.');
        }

        if (in_array($response->status(), [400, 403, 422])) {
            return back()
                ->withErrors($response->json() ?? ['error' => 'Données invalides.'])
                ->withInput();
        }

        abort(502, 'Erreur lors de la modification de la campagne.');
    }

    public function destroy(string $id)
    {
        $response = $this->api->delete("campagnes/{$id}/");

        if ($response->successful() || $response->status() === 204) {
            return redirect()
                ->route('campagnes.index')
                ->with('success', 'Campagne supprimée avec succès.');
        }

        if (in_array($response->status(), [400, 403, 409, 422])) {
            return back()->with(
                'error',
                'Impossible de supprimer cette campagne. Vérifie si elle contient des cycles ou des opérations financières.'
            );
        }

        abort($response->status() === 404 ? 404 : 502);
    }
}