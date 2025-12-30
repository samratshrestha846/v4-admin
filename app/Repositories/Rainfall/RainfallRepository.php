<?php

namespace App\Repositories\Rainfall;

use App\Models\Rainfall;
use App\Repositories\BaseDBRepository;

class RainfallRepository extends BaseDBRepository implements RainfallRepositoryInterface
{
    protected function model(): Rainfall
    {
        return new Rainfall;
    }
}
