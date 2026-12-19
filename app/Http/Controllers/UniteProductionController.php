<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Services\DjangoApiService;
use App\Http\Requests\StoreUniteProductionRequest;

class UniteProductionController extends Controller
{
    /**
     * Liste des unités de production.
     */
    public function index(Request $request, DjangoApiService $django)
    {
        $responseUnites = $django->get('unites-production/');
        $responseExploitations = $django->get('exploitations/');

        if ($responseUnites->failed() || $responseExploitations->failed()) {
            abort(502, 'Impossible de récupérer les données depuis Django.');
        }

        $exploitations = collect($responseExploitations->json())
            ->keyBy('id_exploitation');

        $donnees = collect($responseUnites->json())->map(
            function ($item) use ($exploitations) {
                $unite = (object) $item;

                $exploitation = $exploitations->get(
                    $unite->id_exploitation
                );

                $unite->exploitation = $exploitation
                    ? (object) $exploitation
                    : null;

                return $unite;
            }
        );

        $parPage = 10;
        $page = LengthAwarePaginator::resolveCurrentPage();

        $unites = new LengthAwarePaginator(
            $donnees->forPage($page, $parPage)->values(),
            $donnees->count(),
            $parPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query()
            ]
        );

        return view('unites_production.index', compact('unites'));
    }

    /**
     * Formulaire de création.
     */
    public function create(DjangoApiService $django)
    {
        $response = $django->get('exploitations/');

        if ($response->failed()) {
            abort(502, 'Impossible de récupérer les exploitations.');
        }

        $exploitations = collect($response->json())
            ->filter(fn ($item) => (bool) ($item['actif'] ?? false))
            ->map(fn ($item) => (object) $item);

        return view('unites_production.create', compact('exploitations'));
    }

    /**
     * Création d'une unité.
     */
    public function store(
        StoreUniteProductionRequest $request,
        DjangoApiService $django
    ) {
        $response = $django->post(
            'unites-production/',
            $request->validated()
        );

        if (in_array($response->status(), [400, 422])) {
            return back()
                ->withErrors($response->json())
                ->withInput();
        }

        if ($response->failed()) {
            abort(502, 'Impossible de créer l’unité de production.');
        }

        return redirect()
            ->route('unites-production.index')
            ->with('success', 'Unité de production créée avec succès.');
    }

    /**
     * Détails d'une unité.
     */
    public function show(string $id, DjangoApiService $django)
    {
        $response = $django->get("unites-production/{$id}/");
        $responseExploitations = $django->get('exploitations/');

        if ($response->status() === 404) {
            abort(404);
        }

        if ($response->failed() || $responseExploitations->failed()) {
            abort(502, 'Impossible de récupérer les informations.');
        }

        $unite = (object) $response->json();

        $exploitation = collect($responseExploitations->json())
            ->firstWhere('id_exploitation', $unite->id_exploitation);

        $unite->exploitation = $exploitation
            ? (object) $exploitation
            : null;

        return view('unites_production.show', compact('unite'));
    }

    /**
     * Formulaire de modification.
     */
    public function edit(string $id, DjangoApiService $django)
    {
        $response = $django->get("unites-production/{$id}/");
        $responseExploitations = $django->get('exploitations/');

        if ($response->status() === 404) {
            abort(404);
        }

        if ($response->failed() || $responseExploitations->failed()) {
            abort(502, 'Impossible de récupérer les informations.');
        }

        $unite = (object) $response->json();

        $exploitations = collect($responseExploitations->json())
            ->filter(function ($item) use ($unite) {
                return (bool) ($item['actif'] ?? false)
                    || $item['id_exploitation'] == $unite->id_exploitation;
            })
            ->map(fn ($item) => (object) $item);

        return view(
            'unites_production.edit',
            compact('unite', 'exploitations')
        );
    }

    /**
     * Modification d'une unité.
     */
    public function update(
        StoreUniteProductionRequest $request,
        string $id,
        DjangoApiService $django
    ) {
        $response = $django->put(
            "unites-production/{$id}/",
            $request->validated()
        );

        if ($response->status() === 404) {
            abort(404);
        }

        if (in_array($response->status(), [400, 422])) {
            return back()
                ->withErrors($response->json())
                ->withInput();
        }

        if ($response->failed()) {
            abort(502, 'Impossible de modifier l’unité de production.');
        }

        return redirect()
            ->route('unites-production.index')
            ->with('success', 'Unité de production modifiée avec succès.');
    }

    /**
     * Suppression d'une unité.
     */
    public function destroy(string $id, DjangoApiService $django)
    {
        $response = $django->delete("unites-production/{$id}/");

        if ($response->status() === 404) {
            abort(404);
        }

        if ($response->failed()) {
            abort(502, 'Impossible de supprimer l’unité de production.');
        }

        return redirect()
            ->route('unites-production.index')
            ->with('success', 'Unité de production supprimée avec succès.');
    }
}
