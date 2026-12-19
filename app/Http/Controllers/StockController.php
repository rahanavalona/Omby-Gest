<?php

namespace App\Http\Controllers;

use App\Services\DjangoApiService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StockController extends Controller
{
    public function __construct(
        private DjangoApiService $django
    ) {}

    /**
     * Normaliser les listes paginées ou non paginées de Django.
     */
    private function getList(string $endpoint)
    {
        $response = $this->django->get($endpoint);

        if (!$response->successful()) {
            abort(502, "Impossible de récupérer les données du stock.");
        }

        $data = $response->json();

        return collect($data['results'] ?? $data ?? [])
            ->map(fn ($item) => (object) $item)
            ->values();
    }

    /**
     * Tableau de bord des stocks.
     */
    public function index()
    {
        $stocks = $this->getList('stocks/');
        $intrants = $this->getList('intrants/');
        $mouvements = $this->getList('mouvements-stock/');
        $alertes = $this->getList('stocks/alertes/');

        return view('stocks.index', compact(
            'stocks',
            'intrants',
            'mouvements',
            'alertes'
        ));
    }

    /**
     * Enregistrer un nouvel intrant.
     */
    public function storeIntrant(Request $request)
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:150'],
            'categorie' => ['required', 'string', 'max:100'],
            'unite_mesure' => ['required', 'string', 'max:30'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['actif'] = true;

        $response = $this->django->post(
            'intrants/',
            $validated
        );

        if (in_array($response->status(), [400, 403, 422])) {
            return back()
                ->withErrors(
                    $response->json() ?? [
                        'api' => "Impossible d'enregistrer cet intrant."
                    ]
                )
                ->withInput();
        }

        if (!$response->successful()) {
            abort(502, "Erreur lors de la création de l'intrant.");
        }

        return redirect()
            ->route('stocks.index')
            ->with('success', 'Intrant ajouté avec succès.');
    }

    /**
     * Enregistrer un mouvement de stock.
     */
    public function storeMouvement(Request $request)
    {
        $validated = $request->validate([
            'id_stock' => ['required', 'integer', 'min:1'],
            'type_mouvement' => [
                'required',
                Rule::in(['ENTREE', 'SORTIE', 'AJUSTEMENT']),
            ],
            'quantite' => [
                'required',
                'numeric',
                'between:-999999999.999,999999999.999',
                function ($attribute, $value, $fail) use ($request) {
                    $type = $request->input('type_mouvement');

                    if (in_array($type, ['ENTREE', 'SORTIE']) && $value <= 0) {
                        $fail('La quantité doit être strictement positive.');
                    }

                    if ($type === 'AJUSTEMENT' && $value == 0) {
                        $fail("La quantité d'ajustement doit être non nulle.");
                    }
                },
            ],
            'motif' => ['required', 'string', 'max:255'],
        ]);

        $response = $this->django->post(
            'mouvements-stock/',
            $validated
        );

        if (in_array($response->status(), [400, 403, 404, 422])) {
            $erreurs = $response->json();

            return back()
                ->withErrors(
                    is_array($erreurs)
                        ? $erreurs
                        : ['api' => 'Mouvement de stock refusé.']
                )
                ->withInput();
        }

        if (!$response->successful()) {
            abort(502, "Erreur lors de l'enregistrement du mouvement.");
        }

        return redirect()
            ->route('stocks.index')
            ->with('success', 'Mouvement de stock enregistré avec succès.');
    }

    /**
     * Modifier le seuil d'alerte d'un stock.
     */
    public function updateSeuil(Request $request, int $id)
    {
        $validated = $request->validate([
            'seuil_alerte' => [
                'required',
                'numeric',
                'min:0',
                'max:999999999.999',
            ],
        ]);

        $response = $this->django->patch(
            "stocks/{$id}/seuil-alerte/",
            $validated
        );

        if (in_array($response->status(), [400, 403, 404, 422])) {
            $erreurs = $response->json();

            return back()
                ->withErrors(
                    is_array($erreurs)
                        ? $erreurs
                        : ['api' => 'Modification du seuil refusée.']
                )
                ->withInput();
        }

        if (!$response->successful()) {
            abort(502, "Erreur lors de la modification du seuil d'alerte.");
        }

        return redirect()
            ->route('stocks.index')
            ->with('success', "Seuil d'alerte modifié avec succès.");
    }
}

