<?php

namespace App\Criterias;

use App\Models\Region;
use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;
use Modules\Customer\Http\Requests\CustomerProperty\CustomerPropertyListDTO;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant;

class CustomerPropertyCriteria implements CriteriaInterface
{
    public function __construct(protected CustomerPropertyListDTO $customerPropertyRequestDTO) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->customerPropertyRequestDTO->search) {
            $search = $this->customerPropertyRequestDTO->search;

            $regionIds = Region::where('regions.name', 'like', '%'.$search.'%')
                ->orWhere('regions.state', 'like', '%'.$search.'%')->pluck('id')->toArray();

            $builder->where('customer_properties.name', 'like', '%'.$search.'%')
                ->orWhere('customers.business_name', 'like', '%'.$search.'%')
                ->orWhereIn('customer_properties.region_id', $regionIds);
        }

        if ($this->customerPropertyRequestDTO->sortBy && $this->customerPropertyRequestDTO->sortDirection) {
            if ($this->customerPropertyRequestDTO->sortBy === 'customer.business_name') {
                $builder->orderBy('business_name', $this->customerPropertyRequestDTO->sortDirection);
            } else {
                $builder->orderBy($this->customerPropertyRequestDTO->sortBy, $this->customerPropertyRequestDTO->sortDirection);
            }
        }

        if ($this->customerPropertyRequestDTO->customerId) {
            $builder->where('customer_properties.customer_id', $this->customerPropertyRequestDTO->customerId);
        }

        if ($this->customerPropertyRequestDTO->regionId) {
            $builder->where('region_id', $this->customerPropertyRequestDTO->regionId);
        }

        if (! is_null($this->customerPropertyRequestDTO->isActive)) {
            $builder->where('customer_properties.is_active', $this->customerPropertyRequestDTO->isActive);
        }

        if (! empty($this->customerPropertyRequestDTO->subscribedProducts)) {
            $builder->whereHas('customer', function (Builder $builder) {
                $builder->where(function (Builder $q) {
                    foreach ($this->customerPropertyRequestDTO->subscribedProducts as $subscribedProduct) {
                        $q->orWhereJsonContains(CustomerColumnConstant::SUBSCRIBED_PRODUCTS, $subscribedProduct);
                    }
                });
            });
        }

        return $builder;
    }
}
