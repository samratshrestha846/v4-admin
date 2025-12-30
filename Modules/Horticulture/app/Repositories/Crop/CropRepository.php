<?php

namespace Modules\Horticulture\Repositories\Crop;

use App\Repositories\BaseDBRepository;
use Modules\Horticulture\Models\Crop;

class CropRepository extends BaseDBRepository implements CropRepositoryInterface
{
    protected function model(): Crop
    {
        return new Crop;
    }
}
