<?php

namespace Modules\Site\Repositories\Udose\UDoseRecord;

use App\Constants\DBTables;
use App\Constants\Status;
use App\Repositories\BaseDBRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Site\Models\UdoseRecordAlarm;

class UDoseRecordAlarmRepository extends BaseDBRepository implements UDoseRecordAlarmRepositoryInterface
{
    public function getAggregateOfWaterFlowAndNutrientFlowByDate($startDate, $endDate): Model|Builder|null
    {
        return $this->model()->newQuery()
            ->select(DB::raw('sum(water_flow) as total_water_flow, sum(nutrient_flow) as total_nutrient_flow'))
            ->where('message_date', '>=', $startDate)
            ->where('message_date', '<=', $endDate)
            ->first();
    }

    protected function model(): UdoseRecordAlarm
    {
        return new UdoseRecordAlarm;
    }

    public function getCountOfAlarmsByDate($startDate, $endDate, $creditType = null): Model|Builder|null
    {
        $query = $this->model()->newQuery()
            ->select(DB::raw('count(DISTINCT site_id) as total_alarmed_site, count(site_id) as total_alarms'))
            ->join(DBTables::SITES, 'site_id', DBTables::SITES.'.id')
            ->where('message_date', '>=', $startDate)
            ->where('message_date', '<=', $endDate)
            ->whereNotIn(sprintf('%s.status', DBTables::SITES), [Status::TEST_SITE, Status::INACTIVE]);

        if ($creditType) {
            $query->where('credit_type', $creditType);
        }

        return $query->first();
    }
}
