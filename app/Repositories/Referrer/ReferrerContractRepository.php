<?php

namespace App\Repositories\Referrer;

use App\Models\ReferrerContract;
use App\Repositories\BaseDBRepository;

class ReferrerContractRepository extends BaseDBRepository implements ReferrerContractRepositoryInterface
{
    protected function model(): ReferrerContract
    {
        return new ReferrerContract;
    }
}
