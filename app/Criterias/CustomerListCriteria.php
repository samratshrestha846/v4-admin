<?php

namespace App\Criterias;

use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;
use Modules\Customer\Http\Requests\Customer\CustomerListRequestDTO;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant;

class CustomerListCriteria implements CriteriaInterface
{
    public function __construct(private CustomerListRequestDTO $customerListRequestDTO) {}

    public function apply(Builder $builder): Builder
    {
        $builder->where(CustomerColumnConstant::IS_ACTIVE, $this->customerListRequestDTO->isActive);

        if ($this->customerListRequestDTO->search) {
            $search = $this->customerListRequestDTO->search;
            $builder->where(function ($query) use ($search) {
                $query->where(CustomerColumnConstant::BUSINESS_NAME,
                    'like',
                    '%'.$search.'%')
                    ->orWhere(CustomerColumnConstant::TRADING_NAME,
                        'like',
                        '%'.$search.'%')
                    ->orWhere(CustomerColumnConstant::ABN,
                        'like',
                        '%'.$search.'%');
            });
        }
        if ($this->customerListRequestDTO->sortBy && $this->customerListRequestDTO->sortDirection) {
            $builder->orderBy($this->customerListRequestDTO->sortBy, $this->customerListRequestDTO->sortDirection);
        } else {
            $builder->orderBy('id', 'DESC');
        }

        if (! empty($this->customerListRequestDTO->subscribedProducts)) {
            $builder->where(function ($query) {
                foreach ($this->customerListRequestDTO->subscribedProducts as $productId) {
                    $query->orWhereJsonContains(
                        CustomerColumnConstant::SUBSCRIBED_PRODUCTS,
                        $productId
                    );
                }
            });
        }

        return $builder;
    }
}
