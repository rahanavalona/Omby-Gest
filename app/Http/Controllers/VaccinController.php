<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVaccinRequest;
use App\Services\DjangoApiService;

class VaccinController extends Controller
{
    public function index(DjangoApiService $django)
    {
        $response = $django->get('vaccins/');
        if ($response->failed()) abort(502, 'Impossible de récupérer les vaccins.');

        $vaccins = collect($response->json()['results'] ?? $response->json());
        return view('vaccins.index', compact('vaccins'));
    }

    public function create()
    {
        return view('vaccins.create');
    }

    public function store(StoreVaccinRequest $request, DjangoApiService $django)
    {
        $response = $django->post('vaccins/', $request->validated());

        if ($response->status() === 400 || $response->status() === 422) {
            return back()->withErrors($response->json())->withInput();
        }
        if ($response->failed()) abort(502, 'Impossible d’enregistrer le vaccin.');

        return redirect()->route('vaccins.index')->with('success', 'Vaccin enregistré.');
    }

    public function show(string $id, DjangoApiService $django)
    {
        $response = $django->get("vaccins/{$id}/");
        if ($response->status() === 404) abort(404);
        if ($response->failed()) abort(502);

        return view('vaccins.show', ['vaccin' => (object) $response->json()]);
    }

    public function edit(string $id, DjangoApiService $django)
    {
        $response = $django->get("vaccins/{$id}/");
        if ($response->status() === 404) abort(404);
        if ($response->failed()) abort(502);

        return view('vaccins.edit', ['vaccin' => (object) $response->json()]);
    }

    public function update(StoreVaccinRequest $request, string $id, DjangoApiService $django)
    {
        $response = $django->patch("vaccins/{$id}/", $request->validated());

        if ($response->status() === 404) abort(404);
        if ($response->status() === 400 || $response->status() === 422) {
            return back()->withErrors($response->json())->withInput();
        }
        if ($response->failed()) abort(502);

        return redirect()->route('vaccins.index')->with('success', 'Vaccin modifié.');
    }

    public function destroy(string $id, DjangoApiService $django)
    {
        $response = $django->delete("vaccins/{$id}/");
        if ($response->status() === 404) abort(404);
        if ($response->failed()) abort(502);

        return redirect()->route('vaccins.index')->with('success', 'Vaccin supprimé.');
    }
}