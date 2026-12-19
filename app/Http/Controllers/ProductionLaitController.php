<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductionLaitRequest;
use App\Services\DjangoApiService;
use Illuminate\Http\Request;

class ProductionLaitController extends Controller
{
    public function index(DjangoApiService $django)
    {
        $response = $django->get('productions-lait/');
        $bovinsResponse = $django->get('bovins/');

        if ($response->failed() || $bovinsResponse->failed()) {
            abort(502, 'Impossible de récupérer les données.');
        }

        $productions = collect($response->json()['results'] ?? $response->json());

        $bovins = collect($bovinsResponse->json()['results'] ?? $bovinsResponse->json())
            ->keyBy('id_bovin');

        $productions = $productions->map(function ($item) use ($bovins) {
            $item['bovin'] = $bovins->get($item['id_bovin']);
            return (object) $item;
        });

        return view('productions.index', compact('productions'));
    }

    public function create(DjangoApiService $django)
    {
        $response = $django->get('bovins/');

        if ($response->failed()) {
            abort(502, 'Impossible de récupérer les bovins.');
        }

        $bovins = collect($response->json()['results'] ?? $response->json())
            ->filter(fn ($b) => ($b['statut'] ?? '') === 'ACTIF');

        return view('productions.create', compact('bovins'));
    }

    public function store(
        StoreProductionLaitRequest $request,
        DjangoApiService $django
    ) {
        $response = $django->post(
            'productions-lait/',
            $request->validated()
        );

        if ($response->status() === 400 || $response->status() === 422) {
            return back()->withErrors($response->json())->withInput();
        }

        if ($response->failed()) {
            abort(502, 'Impossible d’enregistrer la production.');
        }

        return redirect()
            ->route('productions.index')
            ->with('success', 'Production laitière enregistrée.');
    }

    public function show(string $id, DjangoApiService $django)
    {
        $response = $django->get("productions-lait/{$id}/");

        if ($response->status() === 404) {
            abort(404);
        }

        if ($response->failed()) {
            abort(502);
        }

        return view('productions.show', [
            'production' => (object) $response->json()
        ]);
    }

    public function edit(string $id, DjangoApiService $django)
    {
        $response = $django->get("productions-lait/{$id}/");
        $bovinsResponse = $django->get('bovins/');

        if ($response->status() === 404) {
            abort(404);
        }

        if ($response->failed() || $bovinsResponse->failed()) {
            abort(502);
        }

        $production = (object) $response->json();
        $bovins = collect(
            $bovinsResponse->json()['results'] ?? $bovinsResponse->json()
        );

        return view('productions.edit', compact('production', 'bovins'));
    }

    public function update(
        StoreProductionLaitRequest $request,
        string $id,
        DjangoApiService $django
    ) {
        $response = $django->patch(
            "productions-lait/{$id}/",
            $request->validated()
        );

        if ($response->status() === 404) {
            abort(404);
        }

        if ($response->status() === 400 || $response->status() === 422) {
            return back()->withErrors($response->json())->withInput();
        }

        if ($response->failed()) {
            abort(502);
        }

        return redirect()
            ->route('productions.index')
            ->with('success', 'Production modifiée avec succès.');
    }

    public function destroy(string $id, DjangoApiService $django)
    {
        $response = $django->delete("productions-lait/{$id}/");

        if ($response->status() === 404) {
            abort(404);
        }

        if ($response->failed()) {
            abort(502);
        }

        return redirect()
            ->route('productions.index')
            ->with('success', 'Production supprimée.');
    }
}
