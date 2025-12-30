<?php

namespace Modules\Horticulture\Repositories\DailyMessage;

use App\Repositories\BaseDBRepository;
use Modules\Horticulture\Models\DailyMessage;

/**
 * @UdoseAgDailyMessageRepository
 */
class UdoseAgDailyMessageRepository extends BaseDBRepository implements UdoseAgDailyMessageRepositoryInterface
{
    protected function model(): DailyMessage
    {
        return new DailyMessage;
    }
}
