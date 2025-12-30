<?php

namespace App\Http\Requests\LabTest;

use Illuminate\Foundation\Http\FormRequest;

class LabTestResultListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lab_sample_id' => ['nullable', 'exists:lab_samples,id'],
        ];
    }
}
