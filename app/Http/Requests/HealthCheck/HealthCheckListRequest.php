<?php

namespace App\Http\Requests\HealthCheck;

use Illuminate\Foundation\Http\FormRequest;

class HealthCheckListRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'search' => '',
            'property_id' => ['nullable', 'exists:customer_properties,id'],
        ];
    }
}
