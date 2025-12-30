<?php

declare(strict_types=1);

namespace Modules\Device\Criterias;

use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;
use Modules\Device\Constants\StockTypes;
use Modules\Device\Http\Requests\Device\DeviceListRequestDTO;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceColumnConstant;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceConfigurationColumnConstant;
use Modules\Device\Models\Concerns\ColumnConstants\StockTypeColumnConstant;

class DeviceListCriteria implements CriteriaInterface
{
    public function __construct(protected DeviceListRequestDTO $deviceListRequestDTO) {}

    public function apply(Builder $builder): Builder
    {
        $this->applySearch($builder);
        $this->applyFilters($builder);
        $this->applyDeviceSpecificFilters($builder);
        $this->applyAction($builder);

        return $builder;
    }

    private function applySearch(Builder $builder): void
    {
        if ($this->deviceListRequestDTO->search) {
            $searchQuery = $this->deviceListRequestDTO->search;
            $builder->orWhere(DeviceColumnConstant::GATEWAY_MODEM_NUMBER, 'like', '%'.$searchQuery.'%')
                ->orWhere(DeviceColumnConstant::SERIAL_NUMBER, 'like', '%'.$searchQuery.'%')
                ->orWhereHas('deviceConfiguration', function ($query) use ($searchQuery) {
                    $query->where(DeviceConfigurationColumnConstant::NAME, 'like', '%'.$searchQuery.'%');
                });
        }
    }

    private function applyFilters(Builder $builder): void
    {
        if ($this->deviceListRequestDTO->telemetry) {
            $builder->where(DeviceColumnConstant::TELEMETRY, 'like', '%'.$this->deviceListRequestDTO->telemetry.'%');
        }

        if ($this->deviceListRequestDTO->config) {
            $builder->where(DeviceColumnConstant::DEVICE_CONFIGURATION_ID, $this->deviceListRequestDTO->config);
        }

        if ($this->deviceListRequestDTO->stock) {
            $builder->where(DeviceColumnConstant::STOCK_TYPE_ID, $this->deviceListRequestDTO->stock);
        }

        if ($this->deviceListRequestDTO->tagIds) {
            $builder->whereHas('tags', function ($query) {
                $query->whereIn('id', $this->deviceListRequestDTO->tagIds);
            });
        }
    }

    private function applyAction(Builder $builder): void
    {
        if ($this->deviceListRequestDTO->action && $this->deviceListRequestDTO->action !== 'filter') {
            $builder->doesntHave('site')
                ->whereHas('stockType', function ($query) {
                    if ($this->deviceListRequestDTO->isTestSite) {
                        $query->whereIn(StockTypeColumnConstant::NAME, StockTypes::STOCK_TYPES_TO_CREATE_TEST_SITE);
                    } else {
                        $query->whereIn(StockTypeColumnConstant::NAME, StockTypes::STOCK_TYPES_TO_CREATE_SITE);
                    }
                });

            if ($this->deviceListRequestDTO->deviceId) {
                $builder->orWhere(DeviceColumnConstant::ID, $this->deviceListRequestDTO->deviceId);
            }
        }
    }

    private function applyDeviceSpecificFilters(Builder $builder): void
    {
        if ($this->deviceListRequestDTO->deviceType) {
            $builder->whereHas('deviceConfiguration', function ($query) {
                $query->where(DeviceConfigurationColumnConstant::TYPE, $this->deviceListRequestDTO->deviceType);
            });
        }

        if ($this->deviceListRequestDTO->variant) {
            $builder->where(DeviceColumnConstant::VARIANT, $this->deviceListRequestDTO->variant);
        }

        if (! is_null($this->deviceListRequestDTO->isRefurbished)) {
            $builder->where(DeviceColumnConstant::IS_REFURBISHED, $this->deviceListRequestDTO->isRefurbished);
        }

        if (! is_null($this->deviceListRequestDTO->hasTelemetry)) {
            $builder->where(DeviceColumnConstant::HAS_TELEMETRY, $this->deviceListRequestDTO->hasTelemetry);
        }

        if (! is_null($this->deviceListRequestDTO->hasFlowMeter)) {
            $builder->where(DeviceColumnConstant::HAS_FLOW_METER, $this->deviceListRequestDTO->hasFlowMeter);
        }
    }
}
