<?php

namespace Modules\Horticulture\Models\Concerns\Criterias;

use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;
use Modules\Horticulture\Http\Requests\ArmedMessage\ArmedMessageListRequestDTO;
use Modules\Horticulture\Models\Concerns\ColumnConstants\ArmedMessageColumnConstant;

class ArmedMessageListCriteria implements CriteriaInterface
{
    public function __construct(protected ArmedMessageListRequestDTO $requestDTO) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->requestDTO->startDate) {
            $builder->where(ArmedMessageColumnConstant::MESSAGE_DATE, '>=', $this->requestDTO->startDate);
        }

        if ($this->requestDTO->endDate) {
            $builder->where(ArmedMessageColumnConstant::MESSAGE_DATE, '<=', $this->requestDTO->endDate);
        }

        return $builder;
    }
}
