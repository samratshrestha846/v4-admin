<?php

namespace App\Criterias;

use App\Http\Requests\Sale\SaleListRequestDTO;
use App\Models\Concerns\ColumnConstants\SaleColumnConstant;
use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;

class SaleListCriteria implements CriteriaInterface
{
    public function __construct(private SaleListRequestDTO $saleListRequestDTO) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->saleListRequestDTO->customerId) {
            $builder = $builder->where('customer_id', $this->saleListRequestDTO->customerId);
        }

        if ($this->saleListRequestDTO->referrerId) {
            $builder = $builder->where('referrer_id', $this->saleListRequestDTO->referrerId);
        }
        if ($this->saleListRequestDTO->search) {
            $builder = $builder->where(
                SaleColumnConstant::PRODUCT_DETAIL,
                'LIKE',
                '%'.$this->saleListRequestDTO->search.'%'
            );
        }
        $builder->orderBy('id', 'DESC');

        return $builder;
    }
}
