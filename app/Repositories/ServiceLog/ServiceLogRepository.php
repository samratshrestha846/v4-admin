<?php

namespace App\Repositories\ServiceLog;

use App\Models\ServiceLog;
use App\Repositories\BaseDBRepository;

class ServiceLogRepository extends BaseDBRepository implements ServiceLogRepositoryInterface
{
    protected function model(): ServiceLog
    {
        return new ServiceLog;
    }
}
