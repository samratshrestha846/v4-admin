<?php

declare(strict_types=1);

namespace Modules\Device\Repositories\DoserUsage;

use App\Repositories\BaseDBRepository;
use Modules\Device\Models\DoserUsage;

class DoserUsageRepository extends BaseDBRepository
{
    protected function model(): DoserUsage
    {
        return new DoserUsage;
    }
}
