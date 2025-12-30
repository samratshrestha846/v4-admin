<?php

namespace Modules\Horticulture\Models\Concerns\Criterias;

use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;
use Modules\Horticulture\Http\Requests\Fertilizer\FertilizerListRequestDTO;
use Modules\Horticulture\Models\Concerns\ColumnConstants\FertilizerColumnConstant;

class FertilizerListCriteria implements CriteriaInterface
{
    public function __construct(protected FertilizerListRequestDTO $requestDTO) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->requestDTO->name) {
            $builder->where(FertilizerColumnConstant::NAME, 'like', $this->requestDTO->name.'%');
        }

        if (! is_null($this->requestDTO->status)) {
            $builder->where(FertilizerColumnConstant::IS_ACTIVE, $this->requestDTO->status);
        }

        return $builder;
    }
}
