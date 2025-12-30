<?php

namespace Modules\Site\Repositories\Udose\UDoseRecord;

use App\Repositories\BaseDBRepository;
use Modules\Site\Models\UdoseRecordFourHour;

class UDoseRecordFourHourRepository extends BaseDBRepository implements UDoseRecordFourHourRepositoryInterface
{
    protected function model(): UdoseRecordFourHour
    {
        return new UdoseRecordFourHour;
    }
}
