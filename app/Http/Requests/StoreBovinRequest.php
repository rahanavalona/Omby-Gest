<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\Bovin;
use Illuminate\Validation\Validator;
use Illuminate\Validation\Rule;

class StoreBovinRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    
public function rules(): array
{
    // Récupérer l'identifiant du bovin en cours de modification.
    $bovinId = $this->route('bovin');

    // Vérifier l'unicité du numéro dans la même exploitation.
    $numeroUnique = Rule::unique('bovins', 'numero_identification')
        ->where(fn ($query) =>
            $query->where(
                'id_exploitation',
                $this->input('id_exploitation')
            )
        );

    // En modification, ignorer le bovin actuel.
    if ($bovinId) {
        $numeroUnique->ignore($bovinId, 'id_bovin');
    }

    return [
        'id_exploitation' => [
            'required',
            'integer',
            'exists:exploitations,id_exploitation',
        ],

        'id_race' => [
            'nullable',
            'integer',
            'exists:races,id_race',
        ],

        'origine' => [
            'sometimes',
            'in:NE_EXPLOITATION,ACHETE',
        ],

        'id_mere' => [
            'nullable',
            'integer',
            'exists:bovins,id_bovin',
            'different:id_pere',
        ],

        'id_pere' => [
            'nullable',
            'integer',
            'exists:bovins,id_bovin',
            'different:id_mere',
        ],

        'numero_identification' => [
            'required',
            'string',
            'max:50',
            $numeroUnique,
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
            'sometimes',
            'in:ACTIF,MALADE,DECEDE,VENDU',
        ],
    ];
}


    /**
     * Ajouter les validations métier après les règles classiques.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {

            // Vérifier que l'exploitation est valide.
            if ($validator->errors()->has('id_exploitation')) {
                return;
            }

            $idExploitation = $this->input('id_exploitation');

            // Vérifier la mère.
            if (
                $this->filled('id_mere')
                && !$validator->errors()->has('id_mere')
            ) {
                $mere = Bovin::find($this->input('id_mere'));

                if ($mere) {
                    if ($mere->sexe !== 'FEMELLE') {
                        $validator->errors()->add(
                            'id_mere',
                            'La mère doit être un bovin de sexe FEMELLE.'
                        );
                    }

                    if ($mere->id_exploitation != $idExploitation) {
                        $validator->errors()->add(
                            'id_mere',
                            'La mère doit appartenir à la même exploitation.'
                        );
                    }
                }
            }

            // Vérifier le père.
            if (
                $this->filled('id_pere')
                && !$validator->errors()->has('id_pere')
            ) {
                $pere = Bovin::find($this->input('id_pere'));

                if ($pere) {
                    if ($pere->sexe !== 'MALE') {
                        $validator->errors()->add(
                            'id_pere',
                            'Le père doit être un bovin de sexe MALE.'
                        );
                    }

                    if ($pere->id_exploitation != $idExploitation) {
                        $validator->errors()->add(
                            'id_pere',
                            'Le père doit appartenir à la même exploitation.'
                        );
                    }
                }
            }
        });
    }

}
