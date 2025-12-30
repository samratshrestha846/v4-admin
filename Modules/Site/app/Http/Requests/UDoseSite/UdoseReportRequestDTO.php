<?php

declare(strict_types=1);

namespace Modules\Site\Http\Requests\UDoseSite;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class UdoseReportRequestDTO
{
    public ?array $siteId;

    public ?int $customerId;

    public ?array $propertyId;

    public ?int $supplementId;

    public ?string $creditType;

    public string $startDate;

    public string $endDate;

    public ?array $columns;

    public ?int $dosingMode;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->dosingMode = $request->has('dosing_mode') ? (int) $request->get('dosing_mode') : null;
        $this->siteId = $request->has('site_id') ? explode(',', $request->input('site_id')) : [];
        $this->customerId = $request->has('customer_id') ? (int) $request->input('customer_id') : null;
        $this->propertyId = $request->has('customer_property_id') ? explode(',', $request->input('customer_property_id')) : [];
        $this->supplementId = $request->has('supplement_id') ? (int) $request->input('supplement_id') : null;
        $this->creditType = $request->input('credit_type');
        $this->startDate = $request->input('start_date');
        $this->endDate = $request->input('end_date') ?: Carbon::now()->format('Y-m-d');
        $this->columns = $request->input('columns') ? explode(',', $request->input('columns')) : [];

        return $this;
    }
}
