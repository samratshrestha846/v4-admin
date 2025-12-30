<?php

namespace App\Repositories\Referrer;

use App\Models\Referrer;
use App\Repositories\BaseDBRepository;

class ReferrerRepository extends BaseDBRepository implements ReferrerRepositoryInterface
{
    protected function model(): Referrer
    {
        return new Referrer;
    }
}
