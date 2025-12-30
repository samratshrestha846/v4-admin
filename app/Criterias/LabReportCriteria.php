<?php

namespace App\Criterias;

use App\Http\Requests\LabReport\LabReportListRequestDTO;
use App\Models\Concerns\ColumnConstants\LabReportColumnConstant;
use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;

class LabReportCriteria implements CriteriaInterface
{
    public function __construct(protected LabReportListRequestDTO $requestDTO) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->requestDTO->status) {
            $builder->where(LabReportColumnConstant::STATUS, $this->requestDTO->status);
        }

        if ($this->requestDTO->search) {
            $builder->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(analysed_by,'$.name')) LIKE?", ["%{$this->requestDTO->search}%"])
                ->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(analysed_by,'$.email')) LIKE?", ["%{$this->requestDTO->search}%"])
                ->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(published_by,'$.name')) LIKE?", ["%{$this->requestDTO->search}%"])
                ->orWhereRaw("JSON_UNQUOTE(JSON_EXTRACT(published_by,'$.email')) LIKE?", ["%{$this->requestDTO->search}%"]);
        }

        if ($this->requestDTO->labSampleId) {
            $builder->whereHas('labSample', function ($builder) {
                $builder->where('lab_sample_type_id', $this->requestDTO->labSampleId);
            });
        }

        return $builder;
    }
}
