<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductionLaitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_bovin' => ['required', 'integer', 'min:1'],
            'date_production' => ['required', 'date'],
            'periode' => ['required', 'in:MATIN,SOIR'],
            'quantite_litres' => ['required', 'numeric', 'gt:0', 'max:999999.99'],
            'observation' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
