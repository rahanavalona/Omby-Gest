<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVaccinRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:150'],
            'maladie_cible' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'laboratoire' => ['nullable', 'string', 'max:150'],
            'actif' => ['required', 'in:0,1'],
        ];
    }
}