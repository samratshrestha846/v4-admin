<?php

namespace Modules\Horticulture\Repositories\Block;

use App\Repositories\BaseDBRepository;
use Modules\Horticulture\Models\Block;

/**
 * @BlockRepository
 */
class BlockRepository extends BaseDBRepository implements BlockRepositoryInterface
{
    protected function model(): Block
    {
        return new Block;
    }
}
