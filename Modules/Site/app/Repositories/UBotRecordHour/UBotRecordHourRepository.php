<?php

namespace Modules\Site\Repositories\UBotRecordHour;

use App\Repositories\BaseDBRepository;
use Modules\Site\Models\UbotRecordHour;

class UBotRecordHourRepository extends BaseDBRepository implements UBotRecordHourRepositoryInterface
{
    protected function model(): UBotRecordHour
    {
        return new UBotRecordHour;
    }
}
