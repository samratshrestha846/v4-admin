<?php

declare(strict_types=1);

namespace Modules\Site\Http\Requests\UDoseSite;

use Illuminate\Foundation\Http\FormRequest;

class UdoseReportRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'site_id' => ['nullable', 'string'],
            'customer_id' => ['nullable', 'integer'],
            'customer_property_id' => ['nullable', 'string'],
            'supplement_id' => ['nullable', 'integer'],
            'credit_type' => ['nullable', 'string'],
            'start_date' => ['required'],
            'end_date' => ['nullable'],
            'columns' => ['nullable', 'string'],
            'dosing_mode' => ['nullable', 'integer'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $columns = $this->input('columns') ? explode(',', $this->input('columns')) : [];

        if (in_array('property', $columns, true)) {
            if (! in_array('identifier', $columns, true)) {
                $columns[] = 'identifier';
            }

            if (! in_array('region', $columns, true)) {
                $columns[] = 'region';
            }
        }

        $this->merge(['columns' => implode(',', $columns)]);
    }
}
