<?php

namespace Modules\Customer\Criterias;

use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;
use Modules\Customer\Http\Requests\CreditAccount\CreditAccountListDTO;
use Modules\Customer\Models\Concerns\ColumnConstants\CreditAccountColumnConstant;

class CreditAccountListCriteria implements CriteriaInterface
{
    public function __construct(private CreditAccountListDTO $creditAccountListDTO) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->creditAccountListDTO->search) {
            $builder->where(function ($query) {
                $query->where(
                    CreditAccountColumnConstant::TRADING_NAME,
                    'like',
                    '%'.$this->creditAccountListDTO->search.'%'
                )->orWhere(
                    CreditAccountColumnConstant::LEGAL_ENTITY_NAME,
                    'like',
                    '%'.$this->creditAccountListDTO->search.'%'
                )->orWhere(
                    CreditAccountColumnConstant::ABN,
                    'like',
                    '%'.$this->creditAccountListDTO->search.'%'
                )->orWhere(
                    CreditAccountColumnConstant::ACN,
                    'like',
                    '%'.$this->creditAccountListDTO->search.'%'
                );
            });
        }
        if ($this->creditAccountListDTO->customerId) {
            $builder->where(CreditAccountColumnConstant::CUSTOMER_ID, $this->creditAccountListDTO->customerId);
        }

        return $builder;
    }
}
