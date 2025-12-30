<?php

namespace App\Criterias;

use App\Http\Requests\Log\LogRequestDTO;
use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;

class LogCriteria implements CriteriaInterface
{
    public function __construct(protected LogRequestDTO $requestDto) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->requestDto->modelType) {
            $builder->where('model_type', $this->requestDto->modelType);
        }

        if ($this->requestDto->modelId) {
            $builder->where('model_id', $this->requestDto->modelId);
        }

        if ($this->requestDto->type) {
            $builder->where('type', $this->requestDto->type);
        }

        if ($this->requestDto->userId) {
            $builder->where('user_id', $this->requestDto->userId);
        }

        if ($this->requestDto->search) {
            $builder->where('description', 'like', '%'.$this->requestDto->search.'%');
        }

        return $builder;
    }
}
