<?php

namespace App\Criterias\Device;

use App\Http\Requests\Device\SiteLocationListRequestDTO;
use App\Models\Concerns\ColumnConstants\SiteLocationColumnConstant;
use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;

class SiteLocationListCriteria implements CriteriaInterface
{
    public function __construct(protected SiteLocationListRequestDTO $siteLocationListRequestDTO) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->siteLocationListRequestDTO->actionType) {
            $builder->where(SiteLocationColumnConstant::ACTION, $this->siteLocationListRequestDTO->actionType);
        }

        if ($this->siteLocationListRequestDTO->dateFrom) {
            $builder->where('site_locations.created_at', '>=', $this->siteLocationListRequestDTO->dateFrom);
        }

        if ($this->siteLocationListRequestDTO->dateTo) {
            $builder->where('site_locations.created_at', '<=', $this->siteLocationListRequestDTO->dateTo);
        }

        if ($this->siteLocationListRequestDTO->deviceId) {
            $builder->where(SiteLocationColumnConstant::DEVICE_ID, $this->siteLocationListRequestDTO->deviceId);
        }
        if ($this->siteLocationListRequestDTO->siteId) {
            $builder->where(SiteLocationColumnConstant::SITE_ID, $this->siteLocationListRequestDTO->siteId);
        }
        if ($this->siteLocationListRequestDTO->sortBy && in_array($this->siteLocationListRequestDTO->sortBy,
            SiteLocationColumnConstant::ALLOWED_SORTING_KEYS, true)) {
            if ($this->siteLocationListRequestDTO->sortBy === 'created_at' || $this->siteLocationListRequestDTO->sortBy === 'action') {
                $builder->orderBy('site_locations.'.$this->siteLocationListRequestDTO->sortBy,
                    $this->siteLocationListRequestDTO->sortDirection);
            }
            if ($this->siteLocationListRequestDTO->sortBy === 'site_name') {
                $builder->join('sites', 'sites.id', 'site_locations.site_id')->orderBy('sites.name',
                    $this->siteLocationListRequestDTO->sortDirection);
            }
            if ($this->siteLocationListRequestDTO->sortBy === 'device_serial_number') {
                $builder->join('devices', 'devices.id', '=', 'site_locations.device_id')
                    ->orderBy('devices.serial_number', $this->siteLocationListRequestDTO->sortDirection);
            }
        }

        return $builder;
    }
}
