<?php

namespace App\Repositories\Livestock;

use App\Models\Livestock\Livestock;
use App\Repositories\BaseDBRepository;

class LivestockRepository extends BaseDBRepository implements LivestockRepositoryInterface
{
    protected function model(): Livestock
    {
        return new Livestock;
    }
}
