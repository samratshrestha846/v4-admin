<?php

namespace Modules\Site\Models\Criterias;

use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;
use Modules\Site\Http\Requests\SitePrimeSchedules\SitePrimeScheduleListRequestDTO;
use Modules\Site\Models\Concerns\ColumnConstants\SitePrimeScheduleColumnConstants;

class SitePrimeScheduleListCriteria implements CriteriaInterface
{
    public function __construct(private readonly SitePrimeScheduleListRequestDTO $sitePrimeScheduleListRequestDTO) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->sitePrimeScheduleListRequestDTO->siteId) {
            $builder->where(SitePrimeScheduleColumnConstants::SITE_ID, $this->sitePrimeScheduleListRequestDTO->siteId);
        }

        return $builder;
    }
}
