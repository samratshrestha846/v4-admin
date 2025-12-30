<?php

namespace App\Criterias;

use App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant;
use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;
use Modules\Site\Http\Requests\UDoseSite\UdoseSiteDropdownListDTO;

readonly class UdoseSiteDropdownCriteria implements CriteriaInterface
{
    public function __construct(
        protected UdoseSiteDropdownListDTO $dto
    ) {}

    public function apply(Builder $builder): Builder
    {
        if (! empty($this->dto->status)) {
            $builder->whereIn(SiteColumnConstant::STATUS, $this->dto->status);
        }

        if ($this->dto->customerPropertyId) {
            $builder->where(SiteColumnConstant::CUSTOMER_PROPERTY_ID, $this->dto->customerPropertyId);
        }

        if (! is_null($this->dto->isDeviceInstalled)) {
            $builder->where(function ($query) {
                if ($this->dto->isDeviceInstalled) {
                    $query->whereNotNull(SiteColumnConstant::DEVICE_ID);
                } else {
                    $query->whereNull(SiteColumnConstant::DEVICE_ID);
                }
                if ($this->dto->siteId) {
                    $query->orWhere(SiteColumnConstant::ID, $this->dto->siteId);
                }
            });
        } elseif ($this->dto->siteId) {
            $builder->where(SiteColumnConstant::ID, $this->dto->siteId);
        }

        return $builder;
    }
}
