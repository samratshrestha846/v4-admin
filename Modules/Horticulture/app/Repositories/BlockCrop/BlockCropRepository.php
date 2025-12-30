<?php

namespace Modules\Horticulture\Repositories\BlockCrop;

use App\Repositories\BaseDBRepository;
use Modules\Horticulture\Models\BlockCrop;

/**
 * @BlockCropRepository
 */
class BlockCropRepository extends BaseDBRepository implements BlockCropRepositoryInterface
{
    protected function model(): BlockCrop
    {
        return new BlockCrop;
    }
}
