<?php

namespace App\Http\Requests\TransportEmission;

use Illuminate\Foundation\Http\FormRequest;

class TransportEmissionCreateRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'origin' => 'required|string|max:100',
            'destination' => 'required|string|max:100',
            'distance' => 'required|numeric',
            'vehicle' => 'required|string|max:50',
            'emission_per_kg' => 'required|numeric',
        ];
    }
}
