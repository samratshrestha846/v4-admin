<?php

namespace App\Http\Requests\AssetUsageReport;

use App\Constants\DBTables;
use Illuminate\Foundation\Http\FormRequest;

class AssetUsageReportRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'report_date' => ['nullable', 'date', 'date_format:Y-m'],
            'customer_id' => ['nullable', 'exists:'.DBTables::CUSTOMERS.',id'],
            'customer_property_id' => ['nullable', 'exists:'.DBTables::CUSTOMER_PROPERTIES.',id'],
        ];
    }

    public function messages(): array
    {
        return [
            'date_from.date_format' => 'The date from must be in the format YYYY-MM-DD.',
            'date_to.date_format' => 'The date to must be in the format YYYY-MM-DD.',
        ];
    }
}
