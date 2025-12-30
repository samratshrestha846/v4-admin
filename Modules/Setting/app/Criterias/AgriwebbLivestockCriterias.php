<?php

namespace Modules\Setting\Criterias;

use App\Repositories\CriteriaInterface;
use Illuminate\Database\Eloquent\Builder;
use Modules\Setting\Http\Requests\AgriwebbLivestock\AgriwebbLivestockListDTO;
use Modules\Setting\Models\Concerns\ColumnConstants\AgriwebbLivestockColumnConstants;

readonly class AgriwebbLivestockCriterias implements CriteriaInterface
{
    public function __construct(protected AgriwebbLivestockListDTO $dto) {}

    public function apply(Builder $builder): Builder
    {
        if ($this->dto->dateFrom) {
            $builder->whereDate('created_at', '>=', $this->dto->dateFrom);
        }

        if ($this->dto->dateTo) {
            $builder->whereDate('created_at', '<=', $this->dto->dateTo);
        }

        if ($this->dto->search) {
            $keyword = $this->dto->search;
            $builder->where(AgriwebbLivestockColumnConstants::NAME, 'like', "%{$keyword}%")
                ->orWhere(AgriwebbLivestockColumnConstants::BREED, 'like', "%{$keyword}%")
                ->orWhere(AgriwebbLivestockColumnConstants::AGE_CLASS, 'like', "%{$keyword}%")
                ->orWhere(AgriwebbLivestockColumnConstants::MANAGEMENT_TAG, 'like', "%{$keyword}%")
                ->orWhere(AgriwebbLivestockColumnConstants::REPORTED_PADDOCK_NAME, 'like', "%{$keyword}%");
        }

        return $builder;
    }
}
