<?php

namespace App\Criterias;

use App\Http\Requests\CeresTag\CeresTagObservationRequestDTO;
use App\Repositories\CriteriaInterface;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class CeresTagObservationListCriteria implements CriteriaInterface
{
    public function __construct(private CeresTagObservationRequestDTO $ceresTagObservationRequestDTO) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->ceresTagObservationRequestDTO->asOfDateFrom) {
            $builder->where('observation_date', '>=', $this->ceresTagObservationRequestDTO->asOfDateFrom);
        }

        if ($this->ceresTagObservationRequestDTO->asOfDateTo) {
            $builder->where('observation_date', '<=', Carbon::create($this->ceresTagObservationRequestDTO->asOfDateTo)->addDay(1)->format('Y-m-d'));
        }

        if ($this->ceresTagObservationRequestDTO->customerPropertyId) {
            $builder->where('customer_property_id', $this->ceresTagObservationRequestDTO->customerPropertyId);
        }
        if ($this->ceresTagObservationRequestDTO->ceresTagId) {
            $builder->whereHas('ceresTag', function (Builder $builder) {
                $builder->where('id', $this->ceresTagObservationRequestDTO->ceresTagId);
            });
        }
        $builder->orderBy('id', 'DESC')
            ->limit(1000);

        return $builder;
    }
}
