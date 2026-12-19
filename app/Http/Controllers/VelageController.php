<?php

namespace App\Http\Controllers;

use App\Services\DjangoApiService;

class VelageController extends SuiviApiController
{
    protected function settings(DjangoApiService $django): array
    {
        $gestations = $this->rows($django->get('gestations/'));
        $options = [];

        foreach ($gestations as $g) {
            if (($g['statut'] ?? '') === 'EN_COURS') {
                $options[$g['id_gestation']] =
                    'Gestation #' . $g['id_gestation'];
            }
        }

        return [
            'title' => 'Gestion des vêlages',
            'singular' => 'un vêlage',
            'endpoint' => 'velages/',
            'route' => 'velages',
            'key' => 'id_velage',
            'columns' => [
                'id_velage' => 'N°',
                'id_gestation' => 'Gestation',
                'date_velage' => 'Date',
                'nombre_veaux' => 'Nombre de veaux',
                'type_velage' => 'Type',
            ],
            'fields' => [
                [
                    'name' => 'id_gestation',
                    'label' => 'Gestation',
                    'type' => 'select',
                    'options' => $options,
                    'required' => true,
                ],
                [
                    'name' => 'date_velage',
                    'label' => 'Date du vêlage',
                    'type' => 'date',
                    'required' => true,
                ],
                [
                    'name' => 'nombre_veaux',
                    'label' => 'Nombre de veaux',
                    'type' => 'number',
                    'required' => true,
                ],
                [
                    'name' => 'type_velage',
                    'label' => 'Type de vêlage',
                    'type' => 'select',
                    'options' => [
                        'NORMAL' => 'Normal',
                        'DIFFICILE' => 'Difficile',
                        'CESARIENNE' => 'Césarienne',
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
            'id_gestation' => 'required|integer|min:1',
            'date_velage' => 'required|date',
            'nombre_veaux' => 'required|integer|min:1',
            'type_velage' => 'required|in:NORMAL,DIFFICILE,CESARIENNE',
            'observation' => 'nullable|string',
        ];
    }
}
