<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBovinRequest;
use App\Services\DjangoApiService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Carbon;

class BovinController extends Controller
{
    protected DjangoApiService $django;

    public function __construct(DjangoApiService $django)
    {
        $this->django = $django;
    }

    /**
     * Récupérer une liste depuis Django.
     */
    private function getList(string $endpoint): Collection
    {
        $response = $this->django->get($endpoint);

        if (!$response->successful()) {
            abort(502, "Erreur lors de la communication avec Django.");
        }

        $data = $response->json();

        return collect($data['results'] ?? $data ?? [])
            ->map(fn ($item) => (object) $item);
    }

    /**
     * Préparer les données d'un bovin pour les vues Blade.
     */
    private function prepareBovin(
        array $data,
        Collection $exploitations,
        Collection $races
    ): object {
        $bovin = (object) $data;

        $bovin->exploitation = $exploitations->firstWhere(
            'id_exploitation',
            $bovin->id_exploitation ?? null
        );

        $bovin->race = $races->firstWhere(
            'id_race',
            $bovin->id_race ?? null
        );

        $bovin->mere = null;
        $bovin->pere = null;

        if (!empty($bovin->date_naissance)) {
            $bovin->date_naissance = Carbon::parse(
                $bovin->date_naissance
            );
        }

        return $bovin;
    }

    /**
     * Afficher la liste des bovins avec filtres.
     */
    public function index(Request $request)
    {
        $params = $request->only([
            'id_exploitation',
            'sexe',
            'statut',
        ]);

        $response = $this->django->get('bovins/', $params);

        if (!$response->successful()) {
            abort(502, "Impossible de récupérer les bovins depuis Django.");
        }

        $data = $response->json();

        $liste = collect($data['results'] ?? $data ?? []);

        $exploitations = $this->getList('exploitations/');
        $races = $this->getList('races/');

        $liste = $liste->map(
            fn ($item) => $this->prepareBovin(
                $item,
                $exploitations,
                $races
            )
        );

        $page = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 10;

        $bovins = new LengthAwarePaginator(
            $liste->forPage($page, $perPage)->values(),
            $data['count'] ?? $liste->count(),
            $perPage,
            $page,
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
                'query' => $request->query(),
            ]
        );

        return view('bovins.index', compact(
            'bovins',
            'exploitations'
        ));
    }

    /**
     * Afficher le formulaire de création.
     */
    public function create()
    {
        $exploitations = $this->getList('exploitations/')
            ->filter(fn ($item) => (bool) ($item->actif ?? true))
            ->sortBy('nom')
            ->values();

        $races = $this->getList('races/')
            ->sortBy('nom')
            ->values();

        $tousLesBovins = $this->getList('bovins/');

        $meres = $tousLesBovins
            ->filter(fn ($item) => $item->sexe === 'FEMELLE')
            ->sortBy('numero_identification')
            ->values();

        $peres = $tousLesBovins
            ->filter(fn ($item) => $item->sexe === 'MALE')
            ->sortBy('numero_identification')
            ->values();

        return view('bovins.create', compact(
            'exploitations',
            'races',
            'meres',
            'peres'
        ));
    }

    /**
     * Enregistrer un nouveau bovin dans Django.
     */
    public function store(StoreBovinRequest $request)
    {
        $response = $this->django->post(
            'bovins/',
            $request->validated()
        );

        if (!$response->successful()) {
            $erreurs = $response->json();

            return back()
                ->withErrors(
                    is_array($erreurs)
                        ? $erreurs
                        : ['error' => 'Erreur lors de la création du bovin.']
                )
                ->withInput();
        }

        return redirect()
            ->route('bovins.index')
            ->with('success', 'Bovin créé avec succès.');
    }

    /**
     * Afficher les détails d'un bovin.
     */
    public function show(string $id)
    {
        $response = $this->django->get("bovins/{$id}/");

        if ($response->status() === 404) {
            abort(404, 'Bovin introuvable.');
        }

        if (!$response->successful()) {
            abort(502, 'Impossible de récupérer ce bovin.');
        }

        $exploitations = $this->getList('exploitations/');
        $races = $this->getList('races/');
        $tousLesBovins = $this->getList('bovins/');

        $bovin = $this->prepareBovin(
            $response->json(),
            $exploitations,
            $races
        );

        $mere = $tousLesBovins->firstWhere(
            'id_bovin',
            $bovin->id_mere
        );

        $pere = $tousLesBovins->firstWhere(
            'id_bovin',
            $bovin->id_pere
        );

        $bovin->mere = $mere;
        $bovin->pere = $pere;

        return view('bovins.show', compact('bovin'));
    }

    /**
     * Afficher le formulaire de modification.
     */
    public function edit(string $id)
    {
        $response = $this->django->get("bovins/{$id}/");

        if ($response->status() === 404) {
            abort(404, 'Bovin introuvable.');
        }

        if (!$response->successful()) {
            abort(502, 'Impossible de récupérer ce bovin.');
        }

        $exploitations = $this->getList('exploitations/')
            ->filter(fn ($item) => (bool) ($item->actif ?? true))
            ->sortBy('nom')
            ->values();

        $races = $this->getList('races/')
            ->sortBy('nom')
            ->values();

        $tousLesBovins = $this->getList('bovins/');

        $bovin = $this->prepareBovin(
            $response->json(),
            $exploitations,
            $races
        );

        $meres = $tousLesBovins
            ->filter(fn ($item) =>
                $item->sexe === 'FEMELLE'
                && $item->id_bovin != $id
            )
            ->sortBy('numero_identification')
            ->values();

        $peres = $tousLesBovins
            ->filter(fn ($item) =>
                $item->sexe === 'MALE'
                && $item->id_bovin != $id
            )
            ->sortBy('numero_identification')
            ->values();

        return view('bovins.edit', compact(
            'bovin',
            'exploitations',
            'races',
            'meres',
            'peres'
        ));
    }

    /**
     * Modifier les informations d'un bovin.
     */
    public function update(StoreBovinRequest $request, string $id)
    {
        $response = $this->django->patch(
            "bovins/{$id}/",
            $request->validated()
        );

        if ($response->status() === 404) {
            abort(404, 'Bovin introuvable.');
        }

        if (!$response->successful()) {
            $erreurs = $response->json();

            return back()
                ->withErrors(is_array($erreurs) ? $erreurs : [
                    'error' => 'Erreur lors de la modification du bovin.'
                ])
                ->withInput();
        }

        return redirect()
            ->route('bovins.index')
            ->with('success', 'Bovin modifié avec succès.');
    }

    /**
     * Marquer un bovin comme décédé.
     * Aucune suppression physique dans la base de données.
     */
    public function destroy(string $id)
    {
        $response = $this->django->patch(
            "bovins/{$id}/",
            ['statut' => 'DECEDE']
        );

        if ($response->status() === 404) {
            abort(404, 'Bovin introuvable.');
        }

        if (!$response->successful()) {
            return redirect()
                ->route('bovins.index')
                ->with('error', 'Impossible de modifier le statut du bovin.');
        }

        return redirect()
            ->route('bovins.index')
            ->with('success', 'Le bovin a été marqué comme décédé.');
    }
}
