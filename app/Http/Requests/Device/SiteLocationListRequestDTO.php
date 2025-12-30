<?php

namespace App\Http\Requests\Device;

use App\Constants\Constants;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class SiteLocationListRequestDTO
{
    public ?int $pageSize;

    public ?string $deviceId;

    public ?string $dateFrom;

    public ?string $dateTo;

    public ?int $siteId;

    public ?string $sortBy;

    public ?string $sortDirection;

    public ?string $actionType;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->pageSize = (int) $request->input('page_size', Constants::DEFAULT_PAGE_SIZE);
        $this->deviceId = (int) $request->input('device_id');
        $this->siteId = (int) $request->input('site_id');
        $this->dateFrom = $request->input('date_from');
        $this->dateTo = $request->input('date_to');
        $this->sortBy = $request->input('sort_by', 'id');
        $this->actionType = $request->input('action_type');
        $this->sortDirection = $request->input('sort_direction', 'DESC');

        return $this;
    }
}
