<?php

namespace Modules\Horticulture\Models\Concerns\Criterias;

use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;
use Modules\Horticulture\Http\Requests\UdoseAgSessionSummary\UdoseAgSessionSummaryListRequestDTO;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgSessionSummaryColumnConstant;

class UdoseAgSessionSummaryListCriteria implements CriteriaInterface
{
    public function __construct(protected UdoseAgSessionSummaryListRequestDTO $requestDTO) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->requestDTO->fromDate) {
            $builder->where(UdoseAgSessionSummaryColumnConstant::STARTED_AT, '>=', $this->requestDTO->fromDate);
        }

        if ($this->requestDTO->toDate) {
            $builder->where(UdoseAgSessionSummaryColumnConstant::STARTED_AT, '<=', $this->requestDTO->toDate);
        }

        return $builder;
    }
}
