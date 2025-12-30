<?php

namespace Modules\Horticulture\Repositories\CropLifeCycle;

use App\Repositories\BaseDBRepository;
use Modules\Horticulture\Models\CropLifeCycle;

class CropLifeCycleRepository extends BaseDBRepository implements CropLifeCycleRepositoryInterface
{
    protected function model(): CropLifeCycle
    {
        return new CropLifeCycle;
    }
}
