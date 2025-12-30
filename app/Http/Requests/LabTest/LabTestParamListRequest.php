<?php

namespace App\Http\Requests\LabTest;

use Illuminate\Foundation\Http\FormRequest;

class LabTestParamListRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'lab_sample_type_id' => ['nullable'],
            'test_type' => ['nullable'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
