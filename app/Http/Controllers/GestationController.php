<?php

namespace App\Http\Controllers;

use App\Services\DjangoApiService;

class GestationController extends SuiviApiController
{
    protected function settings(DjangoApiService $django): array
    {
        $reproductions = $this->rows($django->get('reproductions/'));
        $options = [];

        foreach ($reproductions as $r) {
            $options[$r['id_reproduction']] =
                'Reproduction #' . $r['id_reproduction']
                . ' - ' . ($r['date_reproduction'] ?? '');
        }

        return [
            'title' => 'Gestion des gestations',
            'singular' => 'une gestation',
            'endpoint' => 'gestations/',
            'route' => 'gestations',
            'key' => 'id_gestation',
            'columns' => [
                'id_gestation' => 'N°',
                'id_reproduction' => 'Reproduction',
                'date_confirmation' => 'Confirmation',
                'date_prevue_velage' => 'Vêlage prévu',
                'statut' => 'Statut',
            ],
            'fields' => [
                [
                    'name' => 'id_reproduction',
                    'label' => 'Reproduction',
                    'type' => 'select',
                    'options' => $options,
                    'required' => true,
                ],
                [
                    'name' => 'date_confirmation',
                    'label' => 'Date de confirmation',
                    'type' => 'date',
                    'required' => true,
                ],
                [
                    'name' => 'date_prevue_velage',
                    'label' => 'Date prévue du vêlage',
                    'type' => 'date',
                    'required' => false,
                ],
                [
                    'name' => 'date_fin',
                    'label' => 'Date de fin',
                    'type' => 'date',
                    'required' => false,
                ],
                [
                    'name' => 'statut',
                    'label' => 'Statut',
                    'type' => 'select',
                    'options' => [
                        'EN_COURS' => 'En cours',
                        'TERMINEE' => 'Terminée',
                        'AVORTEE' => 'Avortée',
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
            'id_reproduction' => 'required|integer|min:1',
            'date_confirmation' => 'required|date',
            'date_prevue_velage' => 'nullable|date|after_or_equal:date_confirmation',
            'date_fin' => 'nullable|date|after_or_equal:date_confirmation',
            'statut' => 'required|in:EN_COURS,TERMINEE,AVORTEE',
            'observation' => 'nullable|string',
        ];
    }
}
