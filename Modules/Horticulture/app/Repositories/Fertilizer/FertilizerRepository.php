<?php

namespace Modules\Horticulture\Repositories\Fertilizer;

use App\Repositories\BaseDBRepository;
use Modules\Horticulture\Models\Fertilizer;

class FertilizerRepository extends BaseDBRepository implements FertilizerRepositoryInterface
{
    protected function model(): Fertilizer
    {
        return new Fertilizer;
    }
}
