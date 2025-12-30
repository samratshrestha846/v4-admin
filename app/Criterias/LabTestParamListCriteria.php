<?php

namespace App\Criterias;

use App\Http\Requests\LabTest\LabTestParamListRequestDTO;
use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;

class LabTestParamListCriteria implements CriteriaInterface
{
    public function __construct(protected LabTestParamListRequestDTO $labTestParamListRequestDTO) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->labTestParamListRequestDTO->labSampleTypeId) {
            $builder->where('lab_sample_type_id', $this->labTestParamListRequestDTO->labSampleTypeId);
        }

        if ($this->labTestParamListRequestDTO->testType) {
            $builder->where('test_type', $this->labTestParamListRequestDTO->testType);
        }

        return $builder;
    }
}
