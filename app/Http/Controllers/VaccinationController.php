<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVaccinationRequest;
use App\Services\DjangoApiService;

class VaccinationController extends Controller
{
    public function index(DjangoApiService $django)
    {
        $response = $django->get('vaccinations/');
        $bovinsResponse = $django->get('bovins/');
        $vaccinsResponse = $django->get('vaccins/');

        if ($response->failed() || $bovinsResponse->failed() || $vaccinsResponse->failed()) {
            abort(502, 'Impossible de récupérer les données.');
        }

        $bovins = collect($bovinsResponse->json()['results'] ?? $bovinsResponse->json())
            ->keyBy('id_bovin');
        $vaccins = collect($vaccinsResponse->json()['results'] ?? $vaccinsResponse->json())
            ->keyBy('id_vaccin');

        $vaccinations = collect($response->json()['results'] ?? $response->json())
            ->map(function ($item) use ($bovins, $vaccins) {
                $item['bovin'] = $bovins->get($item['id_bovin']);
                $item['vaccin'] = $vaccins->get($item['id_vaccin']);
                return (object) $item;
            });

        return view('vaccinations.index', compact('vaccinations'));
    }

    public function create(DjangoApiService $django)
    {
        $bovinsResponse = $django->get('bovins/');
        $vaccinsResponse = $django->get('vaccins/');

        if ($bovinsResponse->failed() || $vaccinsResponse->failed()) {
            abort(502, 'Impossible de récupérer les bovins et vaccins.');
        }

        $bovins = collect($bovinsResponse->json()['results'] ?? $bovinsResponse->json())
            ->filter(fn ($b) => ($b['statut'] ?? '') === 'ACTIF');
        $vaccins = collect($vaccinsResponse->json()['results'] ?? $vaccinsResponse->json())
            ->filter(fn ($v) => (int) ($v['actif'] ?? 0) === 1);

        return view('vaccinations.create', compact('bovins', 'vaccins'));
    }

    public function store(StoreVaccinationRequest $request, DjangoApiService $django)
    {
        $response = $django->post('vaccinations/', $request->validated());

        if ($response->status() === 400 || $response->status() === 422) {
            return back()->withErrors($response->json())->withInput();
        }
        if ($response->failed()) abort(502, 'Impossible d’enregistrer la vaccination.');

        return redirect()->route('vaccinations.index')->with('success', 'Vaccination enregistrée.');
    }

    public function show(string $id, DjangoApiService $django)
    {
        $response = $django->get("vaccinations/{$id}/");
        if ($response->status() === 404) abort(404);
        if ($response->failed()) abort(502);

        return view('vaccinations.show', ['vaccination' => (object) $response->json()]);
    }

    public function edit(string $id, DjangoApiService $django)
    {
        $response = $django->get("vaccinations/{$id}/");
        $bovinsResponse = $django->get('bovins/');
        $vaccinsResponse = $django->get('vaccins/');

        if ($response->status() === 404) abort(404);
        if ($response->failed() || $bovinsResponse->failed() || $vaccinsResponse->failed()) {
            abort(502);
        }

        $vaccination = (object) $response->json();
        $bovins = collect($bovinsResponse->json()['results'] ?? $bovinsResponse->json());
        $vaccins = collect($vaccinsResponse->json()['results'] ?? $vaccinsResponse->json());

        return view('vaccinations.edit', compact('vaccination', 'bovins', 'vaccins'));
    }

    public function update(StoreVaccinationRequest $request, string $id, DjangoApiService $django)
    {
        $response = $django->patch("vaccinations/{$id}/", $request->validated());

        if ($response->status() === 404) abort(404);
        if ($response->status() === 400 || $response->status() === 422) {
            return back()->withErrors($response->json())->withInput();
        }
        if ($response->failed()) abort(502);

        return redirect()->route('vaccinations.index')->with('success', 'Vaccination modifiée.');
    }

    public function destroy(string $id, DjangoApiService $django)
    {
        $response = $django->delete("vaccinations/{$id}/");
        if ($response->status() === 404) abort(404);
        if ($response->failed()) abort(502);

        return redirect()->route('vaccinations.index')->with('success', 'Vaccination supprimée.');
    }
}