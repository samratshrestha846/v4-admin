<?php

namespace Modules\Horticulture\Http\Requests\UdoseAgSessionSummary;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

/**
 * @UdoseAgSessionSummaryListRequestDTO
 */
class UdoseAgSessionSummaryListRequestDTO implements RequestDTO
{
    public ?string $fromDate;

    public ?string $toDate;

    public ?int $pageSize;

    public function fromRequest(FormRequest|Request $request): UdoseAgSessionSummaryListRequestDTO
    {
        $this->fromDate = (string) $request->input('from_date');
        $this->toDate = (string) $request->input('to_date');
        $this->pageSize = (int) $request->input('page_size');

        return $this;
    }

    public function toArray(): array
    {
        return [
            'from_date' => $this->fromDate,
            'to_date' => $this->toDate,
            'page_size' => $this->pageSize,
        ];
    }
}
