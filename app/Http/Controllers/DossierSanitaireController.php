<?php

namespace App\Http\Controllers;

use App\Services\DjangoApiService;
use Illuminate\Http\Request;

class DossierSanitaireController extends Controller
{
    /**
     * Afficher la liste des dossiers sanitaires.
     */
    public function index(DjangoApiService $django)
    {
        $response = $django->get('dossiers-sanitaires/');
        $bovinsResponse = $django->get('bovins/');

        if ($response->failed() || $bovinsResponse->failed()) {
            abort(502, 'Impossible de récupérer les dossiers sanitaires.');
        }

        $dossiers = collect(
            $response->json()['results'] ?? $response->json()
        );

        $bovins = collect(
            $bovinsResponse->json()['results'] ?? $bovinsResponse->json()
        )->keyBy('id_bovin');

        $dossiers = $dossiers->map(function ($item) use ($bovins) {
            $item['bovin'] = $bovins->get($item['id_bovin']);
            return (object) $item;
        });

        return view('dossiers_sanitaires.index', compact('dossiers'));
    }

    /**
     * Afficher le formulaire de création.
     */
    public function create(DjangoApiService $django)
    {
        $response = $django->get('bovins/');

        $bovins = $response->successful()
            ? collect($response->json()['results'] ?? $response->json())
            : collect();

        return view('dossiers_sanitaires.create', compact('bovins'));
    }

    /**
     * Enregistrer un nouveau dossier sanitaire.
     */
    public function store(Request $request, DjangoApiService $django)
    {
        $validated = $request->validate([
            'id_bovin' => ['required', 'integer'],
            'date_consultation' => ['required', 'date'],
            'maladie' => ['nullable', 'string', 'max:2000'],
            'diagnostic' => ['nullable', 'string', 'max:2000'],
            'traitement' => ['nullable', 'string', 'max:2000'],
            'observations' => ['nullable', 'string', 'max:2000'],
        ]);

        $response = $django->post(
            'dossiers-sanitaires/',
            $validated
        );

        if ($response->status() === 400 || $response->status() === 422) {
            return back()
                ->withErrors($response->json())
                ->withInput();
        }

        if ($response->status() === 403) {
            return back()->with(
                'error',
                'Vous ne disposez pas des permissions nécessaires.'
            );
        }

        if ($response->failed()) {
            abort(502, 'Impossible d’enregistrer le dossier sanitaire.');
        }

        return redirect()
            ->route('dossiers-sanitaires.index')
            ->with('success', 'Dossier sanitaire enregistré avec succès.');
    }

    /**
     * Afficher les détails d'un dossier sanitaire.
     */
    public function show(string $id, DjangoApiService $django)
    {
        $response = $django->get("dossiers-sanitaires/{$id}/");

        if ($response->status() === 404) {
            abort(404, 'Dossier sanitaire introuvable.');
        }

        if ($response->failed()) {
            abort(502, 'Impossible de récupérer ce dossier.');
        }

        $dossier = (object) $response->json();

        $bovinResponse = $django->get("bovins/{$dossier->id_bovin}/");

        if ($bovinResponse->failed()) {
            abort(502, 'Impossible de récupérer le bovin associé.');
        }

        $bovin = (object) $bovinResponse->json();

        return view('dossiers_sanitaires.show', compact(
            'dossier',
            'bovin'
        ));
    }

    /**
     * Afficher le formulaire de modification.
     */
    public function edit(string $id, DjangoApiService $django)
    {
        $response = $django->get("dossiers-sanitaires/{$id}/");

        if ($response->status() === 404) {
            abort(404);
        }

        if ($response->failed()) {
            abort(502);
        }

        $dossier = (object) $response->json();

        $bovinsResponse = $django->get('bovins/');

        if ($bovinsResponse->failed()) {
            abort(502);
        }

        $bovins = collect(
            $bovinsResponse->json()['results'] ?? $bovinsResponse->json()
        );

        return view('dossiers_sanitaires.edit', compact(
            'dossier',
            'bovins'
        ));
    }

    /**
     * Modifier un dossier sanitaire.
     */
    public function update(Request $request, string $id, DjangoApiService $django)
    {
        $validated = $request->validate([
            'id_bovin' => ['sometimes', 'required', 'integer'],
            'date_consultation' => ['sometimes', 'required', 'date'],
            'maladie' => ['nullable', 'string', 'max:2000'],
            'diagnostic' => ['nullable', 'string', 'max:2000'],
            'traitement' => ['nullable', 'string', 'max:2000'],
            'observations' => ['nullable', 'string', 'max:2000'],
        ]);

        $response = $django->patch(
            "dossiers-sanitaires/{$id}/",
            $validated
        );

        if ($response->status() === 404) {
            abort(404);
        }

        if ($response->status() === 400 || $response->status() === 422) {
            return back()
                ->withErrors($response->json())
                ->withInput();
        }

        if ($response->status() === 403) {
            return back()->with(
                'error',
                'Vous ne disposez pas des permissions nécessaires.'
            );
        }

        if ($response->failed()) {
            abort(502, 'Impossible de modifier le dossier sanitaire.');
        }

        return redirect()
            ->route('dossiers-sanitaires.show', $id)
            ->with('success', 'Dossier sanitaire modifié avec succès.');
    }

    /**
     * Supprimer un dossier sanitaire.
     */
    public function destroy(string $id, DjangoApiService $django)
    {
        $response = $django->delete("dossiers-sanitaires/{$id}/");

        if ($response->status() === 404) {
            abort(404);
        }

        if ($response->status() === 403) {
            return back()->with(
                'error',
                'Vous ne disposez pas des permissions nécessaires.'
            );
        }

        if ($response->failed()) {
            abort(502, 'Impossible de supprimer ce dossier.');
        }

        return redirect()
            ->route('dossiers-sanitaires.index')
            ->with('success', 'Dossier sanitaire supprimé.');
    }
}
