<?php

namespace App\Http\Requests\TransportEmissionTracker;

use App\Models\Supplement;
use App\Models\TransportEmission;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Site\Models\Site;

class TransportEmissionTrackerUpdateRequest extends FormRequest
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
            'site_id' => ['filled', Rule::in(Site::pluck('id'))],
            'transport_emission_id.*' => ['filled', 'distinct:strict', Rule::in(TransportEmission::pluck('id'))],
            'supplement_id' => ['filled', Rule::in(Supplement::pluck('id'))],
            'date_refilled' => 'filled',
            'batch_number' => 'filled|string|max:50',
            'amount_refilled' => 'filled|numeric',
        ];
    }

    /**
     * Get the validation data that applies to the request.
     */
    public function validationData(): array
    {
        return array_merge($this->all(), [
            'site_id' => $this->route('id'),
        ]);
    }
}
