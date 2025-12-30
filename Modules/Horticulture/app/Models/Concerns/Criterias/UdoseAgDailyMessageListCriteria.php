<?php

namespace Modules\Horticulture\Models\Concerns\Criterias;

use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;
use Modules\Horticulture\Http\Requests\UdoseAgDailyMessage\UdoseAgDailyMessageListRequestDTO;
use Modules\Horticulture\Models\Concerns\ColumnConstants\DailyMessageColumnConstant;

class UdoseAgDailyMessageListCriteria implements CriteriaInterface
{
    public function __construct(protected UdoseAgDailyMessageListRequestDTO $requestDTO) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->requestDTO->startDate) {
            $builder->where(DailyMessageColumnConstant::MESSAGE_DATE, '>=', $this->requestDTO->startDate);
        }

        if ($this->requestDTO->endDate) {
            $builder->where(DailyMessageColumnConstant::MESSAGE_DATE, '<=', $this->requestDTO->endDate);
        }

        return $builder;
    }
}
