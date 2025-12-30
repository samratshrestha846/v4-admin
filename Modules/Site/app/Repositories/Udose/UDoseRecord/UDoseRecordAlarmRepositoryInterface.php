<?php

namespace Modules\Site\Repositories\Udose\UDoseRecord;

use App\Repositories\BaseDBRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

interface UDoseRecordAlarmRepositoryInterface extends BaseDBRepositoryInterface
{
    public function getCountOfAlarmsByDate($startDate, $endDate, $creditType = null): Model|Builder|null;
}
