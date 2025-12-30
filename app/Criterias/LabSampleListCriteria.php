<?php

namespace App\Criterias;

use App\Http\Requests\LabTest\LabSampleListRequestDTO;
use App\Models\Concerns\ColumnConstants\LabSampleColumnConstant;
use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;

class LabSampleListCriteria implements CriteriaInterface
{
    public function __construct(private LabSampleListRequestDTO $labSampleListRequestDTO) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->labSampleListRequestDTO->labSampleTypeId) {
            $builder->where(LabSampleColumnConstant::LAB_SAMPLE_TYPE_ID, $this->labSampleListRequestDTO->labSampleTypeId);
        }

        if ($this->labSampleListRequestDTO->siteId) {
            $builder->where(LabSampleColumnConstant::SITE_ID, $this->labSampleListRequestDTO->siteId);
        }

        if ($this->labSampleListRequestDTO->customerId) {
            $builder->whereHas('site.customerProperty.customer',
                function (Builder $builder) {
                    $builder->where('customer_id', $this->labSampleListRequestDTO->customerId);
                });
        }

        if ($this->labSampleListRequestDTO->customerPropertyId) {
            $builder->whereHas('site.customerProperty',
                function (Builder $builder) {
                    $builder->where(LabSampleColumnConstant::CUSTOMER_PROPERTY_ID, $this->labSampleListRequestDTO->customerPropertyId);
                });
        }

        if ($this->labSampleListRequestDTO->search) {
            $builder->where(LabSampleColumnConstant::SAMPLE_ID, 'like', '%'.$this->labSampleListRequestDTO->search.'%')
                ->orWhere(LabSampleColumnConstant::PADDOCK, 'like', '%'.$this->labSampleListRequestDTO->search.'%');
        }

        if ($this->labSampleListRequestDTO->labReportId) {
            $builder->orWhere(LabSampleColumnConstant::LAB_REPORT_ID, $this->labSampleListRequestDTO->labReportId);
        }

        return $builder;
    }
}
