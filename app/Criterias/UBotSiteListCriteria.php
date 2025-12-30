<?php

namespace App\Criterias;

use App\Models\Concerns\ColumnConstants\DeviceColumnConstant;
use App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant;
use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;
use Modules\Customer\Models\CustomerProperty;
use Modules\Site\Http\Requests\UbotSite\UbotSiteListRequestDTO;

class UBotSiteListCriteria implements CriteriaInterface
{
    public function __construct(protected UBotSiteListRequestDTO $uBotSiteListRequestDTO) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->uBotSiteListRequestDTO->search) {
            $builder->where(SiteColumnConstant::NAME, 'like', '%'.$this->uBotSiteListRequestDTO->search.'%')
                ->orWhere(SiteColumnConstant::SITE_NUMBER, 'like', '%'.$this->uBotSiteListRequestDTO->search.'%')
                ->orWhereHas('device', function ($query) {
                    $query->where(DeviceColumnConstant::SERIAL_NUMBER, 'like', '%'.$this->uBotSiteListRequestDTO->search.'%');
                });
        }

        if ($this->uBotSiteListRequestDTO->customerPropertyId) {
            $builder->where(SiteColumnConstant::CUSTOMER_PROPERTY_ID, $this->uBotSiteListRequestDTO->customerPropertyId);
        }

        if ($this->uBotSiteListRequestDTO->customerId) {
            $customerProperties = CustomerProperty::where(CustomerProperty::CUSTOMER_ID, $this->uBotSiteListRequestDTO->customerId)->get();
            $builder->whereIn(SiteColumnConstant::CUSTOMER_PROPERTY_ID, $customerProperties->pluck('id')->toArray());
        }

        if ($this->uBotSiteListRequestDTO->status) {
            $builder->where(SiteColumnConstant::STATUS, $this->uBotSiteListRequestDTO->status);
        }

        return $builder;
    }
}
