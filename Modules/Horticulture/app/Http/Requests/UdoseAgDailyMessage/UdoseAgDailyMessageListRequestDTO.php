<?php

namespace Modules\Horticulture\Http\Requests\UdoseAgDailyMessage;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class UdoseAgDailyMessageListRequestDTO implements RequestDTO
{
    public ?int $pageSize;

    public ?string $search;

    public ?string $startDate;

    public ?string $endDate;

    public function fromRequest(FormRequest|Request $request): UdoseAgDailyMessageListRequestDTO
    {
        $this->pageSize = (int) $request->input('page_size');
        $this->search = (string) $request->input('search');
        $this->startDate = (string) $request->input('from_date');
        $this->endDate = (string) $request->input('to_date');

        return $this;
    }

    public function toArray(): array
    {
        return [
            'page_size' => $this->pageSize,
            'search' => $this->search,
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
        ];
    }
}
