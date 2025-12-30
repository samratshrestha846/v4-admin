<?php

namespace App\Repositories\EmailLog;

use App\Models\EmailLog;
use App\Repositories\BaseDBRepository;

class EmailLogRepository extends BaseDBRepository implements EmailLogRepositoryInterface
{
    protected function model(): EmailLog
    {
        return new EmailLog;
    }
}
