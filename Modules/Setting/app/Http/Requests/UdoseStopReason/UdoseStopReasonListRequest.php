<?php

namespace Modules\Setting\Http\Requests\UdoseStopReason;

use App\Constants\Constants;
use Illuminate\Foundation\Http\FormRequest;

class UdoseStopReasonListRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'page_size' => 'nullable|integer',
            'site_id' => 'nullable|exists:sites,id',
            'customer_id' => 'nullable|integer|exists:customers,id',
            'customer_property_id' => 'nullable|integer|exists:customer_property,id',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date',
            'sort' => 'nullable|string',
            'direction' => 'nullable|string',
        ];
    }

    public function toDTO(): UdoseStopReasonListDTO
    {
        return new UdoseStopReasonListDTO(
            siteId: $this->input('site_id'),
            customerId: $this->input('customer_id'),
            customerPropertyId: $this->input('customer_property_id'),
            sort: $this->input('sort', 'id'),
            direction: $this->input('direction', 'desc'),
            pageSize: $this->input('page_size', Constants::DEFAULT_PAGE_SIZE)
        );
    }
}
