<?php

namespace Modules\Horticulture\Models\Concerns\Criterias;

use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;
use Modules\Horticulture\Http\Requests\Cropable\CropLifeCycleListDTO;

class CropLifeCycleCriteria implements CriteriaInterface
{
    public function __construct(protected CropLifeCycleListDTO $requestDTO) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->requestDTO->cropId) {
            $builder->where('crop_id', $this->requestDTO->cropId);
        }

        return $builder;
    }
}
