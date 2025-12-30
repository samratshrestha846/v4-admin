<?php

namespace Modules\Horticulture\Models\Concerns\Criterias;

use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;
use Modules\Horticulture\Http\Requests\Paddock\PaddockListRequestDTO;
use Modules\Horticulture\Models\Concerns\ColumnConstants\PaddockColumnConstant;

class PaddockListCriteria implements CriteriaInterface
{
    public function __construct(private PaddockListRequestDTO $paddockListRequestDTO) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->paddockListRequestDTO->customerId) {
            $builder->where(PaddockColumnConstant::CUSTOMER_ID, $this->paddockListRequestDTO->customerId);
        }

        if ($this->paddockListRequestDTO->customerPropertyId) {
            $builder->where(PaddockColumnConstant::CUSTOMER_PROPERTY_ID, $this->paddockListRequestDTO->customerPropertyId);
        }

        if ($this->paddockListRequestDTO->search) {
            $builder->orWhere(function (Builder $query) {
                $query->where(PaddockColumnConstant::NAME, 'like', sprintf('%s%%', $this->paddockListRequestDTO->search));
            });
        }

        return $builder;
    }
}
