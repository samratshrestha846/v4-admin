<?php

declare(strict_types=1);

namespace Modules\Setting\Http\Requests\UdoseStopReason;

use App\Constants\DBTables;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UdoseStopReasonReportRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'site_id' => ['nullable',  Rule::exists(DBTables::SITES, 'id')],
            'customer_id' => ['nullable', Rule::exists(DBTables::CUSTOMERS, 'id')],
            'customer_property_id' => ['nullable', Rule::exists(DBTables::CUSTOMER_PROPERTIES, 'id')],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
        ];
    }

    public function toDTO(): UdoseStopReasonReportRequestDTO
    {
        return new UdoseStopReasonReportRequestDTO(
            siteId: $this->filled('site_id') ? (int) $this->input('site_id') : null,
            customerId: $this->filled('customer_id') ? (int) $this->input('customer_id') : null,
            customerPropertyId: $this->filled('customer_property_id') ? (int) $this->input('customer_property_id') : null,
            dateFrom: $this->input('date_from'),
            dateTo: $this->input('date_to'),
        );
    }
}
