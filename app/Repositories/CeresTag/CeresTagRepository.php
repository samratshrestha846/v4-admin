<?php

namespace App\Repositories\CeresTag;

use App\Models\CeresTag\CeresTagDetail;
use App\Repositories\BaseDBRepository;

/**
 * @CeresTagRepository
 */
class CeresTagRepository extends BaseDBRepository implements CeresTagRepositoryInterface
{
    protected function model(): CeresTagDetail
    {
        return new CeresTagDetail;
    }
}
