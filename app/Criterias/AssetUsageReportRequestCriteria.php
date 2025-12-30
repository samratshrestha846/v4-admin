<?php

namespace App\Criterias;

use App\Http\Requests\AssetUsageReport\AssetUsageReportRequestDTO;
use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;

class AssetUsageReportRequestCriteria implements CriteriaInterface
{
    public function __construct(
        protected AssetUsageReportRequestDTO $requestDTO
    ) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->requestDTO->customer_id) {
            $builder->whereHas('site.customerProperty.customer', function ($query) {
                $query->where('id', $this->requestDTO->customer_id);
            });
        }

        if ($this->requestDTO->customer_property_id) {
            $builder->whereHas('site', function ($query) {
                $query->where('customer_property_id', $this->requestDTO->customer_property_id);
            });
        }

        if ($this->requestDTO->reportDate) {
            $builder->where('report_date', 'LIKE', $this->requestDTO->reportDate.'%');
        }

        return $builder;
    }
}
