<?php

namespace App\Repositories\Log;

use App\Models\Log;
use App\Repositories\BaseDBRepository;

class LogRepository extends BaseDBRepository implements LogRepositoryInterface
{
    protected function model(): Log
    {
        return new Log;
    }
}
