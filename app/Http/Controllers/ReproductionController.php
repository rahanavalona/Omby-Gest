<?php

namespace App\Http\Controllers;

use App\Services\DjangoApiService;

class ReproductionController extends SuiviApiController
{
    protected function settings(DjangoApiService $django): array
    {
        $bovins = $this->rows($django->get('bovins/'));
        $actifs = array_filter($bovins, fn($b) => ($b['statut'] ?? '') === 'ACTIF');

        $femelles = [];
        $males = [];

        foreach ($actifs as $bovin) {
            $label = ($bovin['numero_identification'] ?? '') . ' - ' . ($bovin['nom'] ?? '');

            if (($bovin['sexe'] ?? '') === 'FEMELLE') {
                $femelles[$bovin['id_bovin']] = $label;
            }

            if (($bovin['sexe'] ?? '') === 'MALE') {
                $males[$bovin['id_bovin']] = $label;
            }
        }

        return [
            'title' => 'Gestion des reproductions',
            'singular' => 'une reproduction',
            'endpoint' => 'reproductions/',
            'route' => 'reproductions',
            'key' => 'id_reproduction',
            'columns' => [
                'id_reproduction' => 'N°',
                'id_femelle' => 'Femelle',
                'id_male' => 'Mâle',
                'date_reproduction' => 'Date',
                'mode_reproduction' => 'Mode',
            ],
            'fields' => [
                [
                    'name' => 'id_femelle',
                    'label' => 'Femelle',
                    'type' => 'select',
                    'options' => $femelles,
                    'required' => true,
                ],
                [
                    'name' => 'id_male',
                    'label' => 'Mâle (facultatif)',
                    'type' => 'select',
                    'options' => $males,
                    'required' => false,
                ],
                [
                    'name' => 'date_reproduction',
                    'label' => 'Date de reproduction',
                    'type' => 'date',
                    'required' => true,
                ],
                [
                    'name' => 'mode_reproduction',
                    'label' => 'Mode de reproduction',
                    'type' => 'select',
                    'options' => [
                        'NATURELLE' => 'Naturelle',
                        'INSEMINATION_ARTIFICIELLE' => 'Insémination artificielle',
                    ],
                    'required' => true,
                ],
                [
                    'name' => 'observation',
                    'label' => 'Observation',
                    'type' => 'textarea',
                    'required' => false,
                ],
            ],
        ];
    }

    protected function rules(): array
    {
        return [
            'id_femelle' => 'required|integer|min:1',
            'id_male' => 'nullable|integer|min:1',
            'date_reproduction' => 'required|date',
            'mode_reproduction' => 'required|in:NATURELLE,INSEMINATION_ARTIFICIELLE',
            'observation' => 'nullable|string',
        ];
    }
}
