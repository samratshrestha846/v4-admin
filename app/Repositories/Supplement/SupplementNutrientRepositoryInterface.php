<?php

namespace App\Repositories\Supplement;

use App\Repositories\BaseDBRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

interface SupplementNutrientRepositoryInterface extends BaseDBRepositoryInterface
{
    public function getAllNonMethaneReducer(): Collection;

    public function getAllMethaneReducer(): Collection;
}
