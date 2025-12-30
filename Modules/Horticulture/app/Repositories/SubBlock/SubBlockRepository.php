<?php

namespace Modules\Horticulture\Repositories\SubBlock;

use App\Repositories\BaseDBRepository;
use Modules\Horticulture\Models\SubBlock;

/**
 * @SubBlockRepository
 */
class SubBlockRepository extends BaseDBRepository implements SubBlockRepositoryInterface
{
    protected function model(): SubBlock
    {
        return new SubBlock;
    }
}
