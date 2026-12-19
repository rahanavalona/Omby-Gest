<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVaccinationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_bovin' => ['required', 'integer', 'min:1'],
            'id_vaccin' => ['required', 'integer', 'min:1'],
            'date_vaccination' => ['required', 'date'],
            'dose' => ['nullable', 'string', 'max:50'],
            'numero_lot' => ['nullable', 'string', 'max:100'],
            'date_prochain_rappel' => ['nullable', 'date', 'after_or_equal:date_vaccination'],
            'observation' => ['nullable', 'string'],
        ];
    }
}