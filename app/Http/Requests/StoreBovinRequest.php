<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBovinRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_exploitation' => [
                'required',
                'integer',
                'min:1',
            ],

            'id_race' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'origine' => [
                'required',
                'in:NE_EXPLOITATION,ACHETE',
            ],

            'id_mere' => [
                'nullable',
                'integer',
                'min:1',
                'different:id_pere',
            ],

            'id_pere' => [
                'nullable',
                'integer',
                'min:1',
                'different:id_mere',
            ],

            'numero_identification' => [
                'required',
                'string',
                'max:50',
            ],

            'nom' => [
                'nullable',
                'string',
                'max:100',
            ],

            'sexe' => [
                'required',
                'in:MALE,FEMELLE',
            ],

            'date_naissance' => [
                'nullable',
                'date',
                'before_or_equal:today',
            ],

            'robe' => [
                'nullable',
                'string',
                'max:100',
            ],

            'photo' => [
                'nullable',
                'string',
                'max:255',
            ],

            'statut' => [
                'required',
                'in:ACTIF,MALADE,DECEDE,VENDU',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'id_exploitation.required' =>
                'Veuillez sélectionner une exploitation.',

            'id_exploitation.integer' =>
                'L’exploitation sélectionnée est invalide.',

            'id_race.integer' =>
                'La race sélectionnée est invalide.',

            'origine.required' =>
                'Veuillez préciser l’origine du bovin.',

            'origine.in' =>
                'L’origine doit être NE_EXPLOITATION ou ACHETE.',

            'id_mere.integer' =>
                'La mère sélectionnée est invalide.',

            'id_pere.integer' =>
                'Le père sélectionné est invalide.',

            'id_mere.different' =>
                'La mère et le père doivent être deux bovins différents.',

            'id_pere.different' =>
                'La mère et le père doivent être deux bovins différents.',

            'numero_identification.required' =>
                'Le numéro d’identification est obligatoire.',

            'numero_identification.max' =>
                'Le numéro d’identification ne doit pas dépasser 50 caractères.',

            'nom.max' =>
                'Le nom ne doit pas dépasser 100 caractères.',

            'sexe.required' =>
                'Veuillez sélectionner le sexe du bovin.',

            'sexe.in' =>
                'Le sexe doit être MALE ou FEMELLE.',

            'date_naissance.date' =>
                'La date de naissance est invalide.',

            'date_naissance.before_or_equal' =>
                'La date de naissance ne peut pas être dans le futur.',

            'robe.max' =>
                'La robe ne doit pas dépasser 100 caractères.',

            'photo.max' =>
                'Le chemin de la photo ne doit pas dépasser 255 caractères.',

            'statut.required' =>
                'Veuillez sélectionner le statut du bovin.',

            'statut.in' =>
                'Le statut sélectionné est invalide.',
        ];
    }
}