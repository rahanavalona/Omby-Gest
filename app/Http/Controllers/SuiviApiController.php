<?php

namespace App\Http\Controllers;

use App\Services\DjangoApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

abstract class SuiviApiController extends Controller
{
    abstract protected function settings(DjangoApiService $django): array;
    abstract protected function rules(): array;

    protected function rows($response): array
    {
        if (!$response->successful()) {
            return [];
        }

        $data = $response->json();

        $rows = $data['results'] ?? $data ?? [];

        return is_array($rows) ? $rows : [];
    }

    protected function toItem($response): array
    {
        $data = $response->json();

        return is_array($data) ? $data : [];
    }

    protected function friendlyErrors($response): array
    {
        $json = $response->json();

        if (is_array($json)) {
            $errors = [];
            foreach (Arr::dot($json) as $key => $value) {
                $field = explode('.', (string) $key)[0];
                $errors[$field][] = is_string($value) ? $value : json_encode($value, JSON_UNESCAPED_UNICODE);
            }
            if (!empty($errors)) {
                return $errors;
            }
        }

        return ['api' => 'Erreur lors de la communication avec Django (' . $response->status() . ').'];
    }

    public function index(DjangoApiService $django)
    {
        $config = $this->settings($django);
        $response = $django->get($config['endpoint']);

        if (!$response->successful()) {
            return view('suivi.index', [
                'config' => $config,
                'items' => [],
            ])->withErrors(['api' => 'Impossible de récupérer les données depuis Django (' . $response->status() . ').']);
        }

        $items = $this->rows($response);

        return view('suivi.index', compact('config', 'items'));
    }

    public function create(DjangoApiService $django)
    {
        $config = $this->settings($django);
        $item = [];

        return view('suivi.form', compact('config', 'item'));
    }

    public function store(Request $request, DjangoApiService $django)
    {
        $config = $this->settings($django);
        $data = $request->validate($this->rules());

        $response = $django->post($config['endpoint'], $data);

        if (!$response->successful()) {
            return back()->withInput()->withErrors($this->friendlyErrors($response));
        }

        return redirect()->route($config['route'] . '.index')
            ->with('success', 'Enregistrement ajouté avec succès.');
    }

    public function show(string $id, DjangoApiService $django)
    {
        $config = $this->settings($django);
        $response = $django->get($config['endpoint'] . $id . '/');

        if (!$response->successful()) {
            abort(404, 'Enregistrement introuvable.');
        }

        $item = $this->toItem($response);

        return view('suivi.show', compact('config', 'item'));
    }

    public function edit(string $id, DjangoApiService $django)
    {
        $config = $this->settings($django);
        $response = $django->get($config['endpoint'] . $id . '/');

        if (!$response->successful()) {
            abort(404, 'Enregistrement introuvable.');
        }

        $item = $this->toItem($response);

        return view('suivi.form', compact('config', 'item'));
    }

    public function update(Request $request, string $id, DjangoApiService $django)
    {
        $config = $this->settings($django);
        $data = $request->validate($this->rules());

        $response = $django->patch($config['endpoint'] . $id . '/', $data);

        if (!$response->successful()) {
            return back()->withInput()->withErrors($this->friendlyErrors($response));
        }

        return redirect()->route($config['route'] . '.index')
            ->with('success', 'Modification effectuée avec succès.');
    }

    public function destroy(string $id, DjangoApiService $django)
    {
        $config = $this->settings($django);
        $response = $django->delete($config['endpoint'] . $id . '/');

        if (!$response->successful()) {
            return back()->withErrors($this->friendlyErrors($response));
        }

        return redirect()->route($config['route'] . '.index')
            ->with('success', 'Enregistrement supprimé.');
    }
}
