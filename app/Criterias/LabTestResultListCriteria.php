<?php

namespace App\Criterias;

use App\Http\Requests\LabTest\LabTestResultListRequestDTO;
use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;

class LabTestResultListCriteria implements CriteriaInterface
{
    public function __construct(protected LabTestResultListRequestDTO $labTestResultListRequestDTO) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->labTestResultListRequestDTO->labSampleId) {
            $builder->where('id', $this->labTestResultListRequestDTO->labSampleId);
        }

        return $builder;
    }
}
