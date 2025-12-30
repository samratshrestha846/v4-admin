<?php

namespace Modules\Note\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class NoteListRequestDTO
{
    public ?int $pageSize;

    public ?string $dateFrom;

    public ?string $dateTo;

    public ?string $deviceSerialNumber;

    public ?int $performerId;

    public ?int $customerPropertyId;

    public function fromRequest(FormRequest|Request $request): NoteListRequestDTO
    {
        $this->pageSize = (int) $request->input('page_size');
        $this->dateFrom = (string) $request->input('date_from');
        $this->dateTo = (string) $request->input('date_to');
        $this->deviceSerialNumber = $request->input('performer_id') ? (int) $request->input('device_serial_number') : null;
        $this->performerId = $request->input('performer_id') ? (int) $request->input('performer_id') : null;
        $this->customerPropertyId = (int) $request->input('customer_property_id') ? $request->input('customer_property_id') : null;

        return $this;
    }
}
