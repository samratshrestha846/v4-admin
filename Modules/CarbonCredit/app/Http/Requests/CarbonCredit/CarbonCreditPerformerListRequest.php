<?php

declare(strict_types=1);

namespace Modules\CarbonCredit\Http\Requests\CarbonCredit;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class CarbonCreditPerformerListRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d'],
            'page' => ['nullable', 'integer', 'min:1'],
            'page_size' => ['nullable', 'integer', 'min:1'],
            'customer_property_id' => ['nullable', 'integer'],
            'site_id' => ['nullable', 'integer'],
            'customer_id' => ['nullable', 'integer'],
        ];
    }

    public function toDto(): CarbonCreditPerformerListDTO
    {
        $now = Carbon::now();

        return new CarbonCreditPerformerListDTO(
            dateFrom: $this->input('date_from', $now->subMonths(3)->format('Y-m-d')),
            dateTo: $this->input('date_to', Carbon::now()->format('Y-m-d')),
            siteId: $this->input('site_id', null) ? (int) $this->input('site_id', null) : null,
            customerPropertyId: $this->input('customer_property_id', null) ? (int) $this->input('customer_property_id', null) : null,
            customerId: $this->input('customer_id', null) ? (int) $this->input('customer_id', null) : null,
            sortBy: $this->input('sort_by'),
            sortOrder: $this->input('sorting_order')
        );
    }
}
