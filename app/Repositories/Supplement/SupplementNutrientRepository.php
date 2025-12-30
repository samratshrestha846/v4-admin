<?php

namespace App\Repositories\Supplement;

use App\Models\Concerns\ColumnConstants\Supplement\SupplementNutrientColumnConstantInterface;
use App\Models\Supplement\SupplementNutrient;
use App\Repositories\BaseDBRepository;
use Illuminate\Database\Eloquent\Collection;

class SupplementNutrientRepository extends BaseDBRepository implements SupplementNutrientRepositoryInterface
{
    public function getAllNonMethaneReducer(): Collection
    {
        return $this->getAll(function ($builder) {
            $builder->where(function ($builder) {
                $builder->where(SupplementNutrientColumnConstantInterface::IS_METHANE_REDUCER, false)->orWhereNull(
                    SupplementNutrientColumnConstantInterface::IS_METHANE_REDUCER
                );
            });
        });
    }

    public function getAllMethaneReducer(): Collection
    {
        return $this->getAll(function ($builder) {
            $builder->where(SupplementNutrientColumnConstantInterface::IS_METHANE_REDUCER, true);
        });
    }

    protected function model(): SupplementNutrient
    {
        return new SupplementNutrient;
    }
}
