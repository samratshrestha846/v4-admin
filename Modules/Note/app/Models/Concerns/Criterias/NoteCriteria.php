<?php

namespace Modules\Note\Models\Concerns\Criterias;

use App\Models\Site;
use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;
use Modules\Note\Http\Requests\NoteListRequestDTO;

class NoteCriteria implements CriteriaInterface
{
    public function __construct(private readonly NoteListRequestDTO $requestDTO) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->requestDTO->dateFrom) {
            $builder->whereDate('created_at', '>=', $this->requestDTO->dateFrom);
        }
        if ($this->requestDTO->dateTo) {
            $builder->whereDate('created_at', '<=', $this->requestDTO->dateTo);
        }

        if ($this->requestDTO->customerPropertyId) {
            $siteIds = Site::where('customer_property_id', $this->requestDTO->customerPropertyId)->pluck('id')->toArray();
            $builder->whereIn('site_id', $siteIds);
        }

        if ($this->requestDTO->performerId) {
            $builder->where('created_by', $this->requestDTO->performerId);
        }

        if ($this->requestDTO->deviceSerialNumber) {
            $builder->where('device_serial_number', $this->requestDTO->deviceSerialNumber);
        }

        return $builder;
    }
}
