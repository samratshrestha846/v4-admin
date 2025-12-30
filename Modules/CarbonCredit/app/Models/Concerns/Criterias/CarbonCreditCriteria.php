<?php

declare(strict_types=1);

namespace Modules\CarbonCredit\Models\Concerns\Criterias;

use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;
use Modules\CarbonCredit\Http\Requests\CarbonCredit\CarbonCreditKpiDTO;
use Modules\CarbonCredit\Models\Concerns\ColumnConstants\CarbonCreditColumnConstant;

readonly class CarbonCreditCriteria implements CriteriaInterface
{
    public function __construct(
        private CarbonCreditKpiDTO $carbonCreditKpiDTO
    ) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->carbonCreditKpiDTO->siteId) {
            $builder->where(CarbonCreditColumnConstant::SITE_ID, $this->carbonCreditKpiDTO->siteId);
        }

        if ($this->carbonCreditKpiDTO->customerId) {
            $builder->whereHas('site.customerProperty.customer', function (Builder $builder) {
                $builder->where('id', $this->carbonCreditKpiDTO->customerId);
            });
        }

        if ($this->carbonCreditKpiDTO->customerPropertyId) {
            $builder->whereHas('site.customerProperty', function (Builder $builder) {
                $builder->where('id', $this->carbonCreditKpiDTO->customerPropertyId);
            });
        }

        return $builder;
    }
}
