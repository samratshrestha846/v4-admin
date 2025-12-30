<?php

namespace App\Repositories\CeresTag;

use App\Models\CeresTag\CeresTagAlert;
use App\Repositories\BaseDBRepository;
use Illuminate\Database\Eloquent\Model;

/**
 * @CeresTagRepository
 */
class CeresTagAlertRepository extends BaseDBRepository implements CeresTagAlertRepositoryInterface
{
    protected function model(): Model
    {
        return new CeresTagAlert;
    }
}
