<?php

namespace App\Http\Requests\TransportEmission;

use Illuminate\Foundation\Http\FormRequest;

class TransportEmissionUpdateRequest extends FormRequest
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
            'origin' => 'filled|string|max:100',
            'destination' => 'filled|string|max:100',
            'distance' => 'filled|numeric',
            'vehicle' => 'filled|string|max:50',
            'emission_per_kg' => 'filled|numeric',
        ];
    }
}
