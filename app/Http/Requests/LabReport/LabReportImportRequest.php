<?php

namespace App\Http\Requests\LabReport;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LabReportImportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'lab_test_param_id' => ['required', Rule::exists('lab_test_params', 'id')],
            'file' => ['required', 'mimes:csv'],
        ];
    }
}
