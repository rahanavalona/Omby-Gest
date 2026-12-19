<?php

namespace App\Http\Controllers;

use App\Services\DjangoApiService;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    protected DjangoApiService $api;

    public function __construct(DjangoApiService $api)
    {
        $this->api = $api;
    }

    private function liste($response)
    {
        if (!$response->successful()) {
            abort(502, 'Impossible de récupérer les données financières.');
        }

        $data = $response->json();

        return collect($data['results'] ?? $data ?? [])
            ->map(fn ($item) => (object) $item);
    }

    public function index()
    {
        $operations = $this->liste(
            $this->api->get('operations-financieres/')
        );

        $categories = $this->liste(
            $this->api->get('categories-financieres/')
        );

        $resumeResponse = $this->api->get('operations-financieres/resume/');

        if (!$resumeResponse->successful()) {
            abort(502, 'Impossible de calculer la rentabilité.');
        }

        $resume = (object) $resumeResponse->json();

        return view('finances.index', compact(
            'operations',
            'categories',
            'resume'
        ));
    }

    public function create()
    {
        $categories = $this->liste(
            $this->api->get('categories-financieres/')
        );

        $campagnes = $this->liste(
            $this->api->get('campagnes/')
        );

        $cycles = $this->liste(
            $this->api->get('cycles-production/')
        );

        return view('finances.create', compact(
            'categories',
            'campagnes',
            'cycles'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_categorie_financiere' => ['required', 'integer'],
            'id_campagne' => ['nullable', 'integer'],
            'id_cycle_production' => ['nullable', 'integer'],
            'type' => ['required', 'in:DEPENSE,RECETTE'],
            'libelle' => ['required', 'string', 'max:180'],
            'montant' => ['required', 'numeric', 'gt:0'],
            'date_operation' => ['required', 'date'],
            'mode_paiement' => ['nullable', 'string', 'max:40'],
            'reference' => ['nullable', 'string', 'max:100'],
            'observation' => ['nullable', 'string'],
        ]);

        $response = $this->api->post(
            'operations-financieres/',
            $validated
        );

        if ($response->successful()) {
            return redirect()
                ->route('finances.index')
                ->with('success', 'Opération financière enregistrée avec succès.');
        }

        if (in_array($response->status(), [400, 403, 422])) {
            return back()
                ->withErrors($response->json() ?? [
                    'error' => 'Les données financières sont invalides.'
                ])
                ->withInput();
        }

        abort(502, 'Erreur lors de l’enregistrement de l’opération.');
    }

    public function edit(string $id)
    {
        $operationResponse = $this->api->get(
            "operations-financieres/{$id}/"
        );

        if (!$operationResponse->successful()) {
            abort($operationResponse->status() === 404 ? 404 : 502);
        }

        $operation = (object) $operationResponse->json();

        $categories = $this->liste(
            $this->api->get('categories-financieres/')
        );

        $campagnes = $this->liste(
            $this->api->get('campagnes/')
        );

        $cycles = $this->liste(
            $this->api->get('cycles-production/')
        );

        return view('finances.edit', compact(
            'operation',
            'categories',
            'campagnes',
            'cycles'
        ));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'id_categorie_financiere' => ['required', 'integer'],
            'id_campagne' => ['nullable', 'integer'],
            'id_cycle_production' => ['nullable', 'integer'],
            'type' => ['required', 'in:DEPENSE,RECETTE'],
            'libelle' => ['required', 'string', 'max:180'],
            'montant' => ['required', 'numeric', 'gt:0'],
            'date_operation' => ['required', 'date'],
            'mode_paiement' => ['nullable', 'string', 'max:40'],
            'reference' => ['nullable', 'string', 'max:100'],
            'observation' => ['nullable', 'string'],
        ]);

        $response = $this->api->put(
            "operations-financieres/{$id}/",
            $validated
        );

        if ($response->successful()) {
            return redirect()
                ->route('finances.index')
                ->with('success', 'Opération financière modifiée avec succès.');
        }

        if (in_array($response->status(), [400, 403, 422])) {
            return back()
                ->withErrors($response->json() ?? [
                    'error' => 'Les données financières sont invalides.'
                ])
                ->withInput();
        }

        abort(502, 'Erreur lors de la modification de l’opération.');
    }

    public function destroy(string $id)
    {
        $response = $this->api->delete(
            "operations-financieres/{$id}/"
        );

        if ($response->successful() || $response->status() === 204) {
            return redirect()
                ->route('finances.index')
                ->with('success', 'Opération supprimée avec succès.');
        }

        if (in_array($response->status(), [400, 403, 422])) {
            return back()->with(
                'error',
                'Vous ne pouvez pas supprimer cette opération.'
            );
        }

        abort($response->status() === 404 ? 404 : 502);
    }

    public function categories()
    {
        $categories = $this->liste(
            $this->api->get('categories-financieres/')
        );

        return view('finances.categories', compact('categories'));
    }

    public function storeCategorie(Request $request)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:DEPENSE,RECETTE'],
            'description' => ['nullable', 'string'],
        ]);

        $response = $this->api->post(
            'categories-financieres/',
            $validated
        );

        if ($response->successful()) {
            return redirect()
                ->route('finances.categories')
                ->with('success', 'Catégorie créée avec succès.');
        }

        if (in_array($response->status(), [400, 403, 422])) {
            return back()
                ->withErrors($response->json() ?? [
                    'error' => 'Impossible de créer cette catégorie.'
                ])
                ->withInput();
        }

        abort(502, 'Erreur lors de la création de la catégorie.');
    }

    public function destroyCategorie(string $id)
    {
        $response = $this->api->delete(
            "categories-financieres/{$id}/"
        );

        if ($response->successful() || $response->status() === 204) {
            return redirect()
                ->route('finances.categories')
                ->with('success', 'Catégorie supprimée avec succès.');
        }

        if (in_array($response->status(), [400, 403, 422])) {
            return back()->with(
                'error',
                'Cette catégorie est peut-être utilisée par des opérations. Désactive-la plutôt que de la supprimer.'
            );
        }

        abort($response->status() === 404 ? 404 : 502);
    }
}
