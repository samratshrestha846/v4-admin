<?php

namespace Modules\CarbonCredit\Http\Requests\CarbonCredit;

use App\Constants\DBTables;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CarbonCreditKpiRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d'],
            'site_id' => ['nullable', 'integer', 'exists:sites,id'],
            'customer_id' => ['nullable', 'integer', Rule::exists(DBTables::CUSTOMERS, 'id')],
            'customer_property_id' => ['nullable', 'integer', Rule::exists(DBTables::CUSTOMER_PROPERTIES, 'id')],
        ];
    }

    public function toDto(): CarbonCreditKpiDTO
    {
        return new CarbonCreditKpiDTO(
            dateFrom: $this->input('date_from', now()->subMonths(3)->format('Y-m-d')),
            dateTo: $this->input('date_to', now()->format('Y-m-d')),
            siteId: $this->input('site_id'),
            customerId: $this->input('customer_id'),
            customerPropertyId: $this->input('customer_property_id'),
        );
    }
}
