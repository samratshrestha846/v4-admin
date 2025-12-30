<?php

namespace App\Http\Requests\LabReport;

use Illuminate\Foundation\Http\FormRequest;

class LabReportListRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'page_size' => ['integer'],
            'status' => ['nullable', 'string'],
            'search' => ['nullable', 'string'],
            'lab_sample_id' => ['nullable', 'integer'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
