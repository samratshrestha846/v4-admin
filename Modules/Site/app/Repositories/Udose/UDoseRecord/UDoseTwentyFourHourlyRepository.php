<?php

namespace Modules\Site\Repositories\Udose\UDoseRecord;

use App\Constants\DBTables;
use App\Constants\Status;
use App\Repositories\BaseDBRepository;
use Carbon\Carbon;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Modules\Site\Models\UdoseRecordTwentyFourHour;

class UDoseTwentyFourHourlyRepository extends BaseDBRepository implements UDoseTwentyFourHourlyRepositoryInterface
{
    public function getBySiteId(int $siteId, ?Closure $closure = null): Collection|array
    {
        $query = $this->getBySiteIdQuery($siteId);
        if ((bool) $closure) {
            $closure($query);
        }

        return $query->get();
    }

    protected function getBySiteIdQuery(int $siteId): Builder
    {
        return $this->model()->newQuery()
            ->where('site_id', $siteId);
    }

    protected function model(): UdoseRecordTwentyFourHour
    {
        return new UdoseRecordTwentyFourHour;
    }

    public function getRainFallBySiteId(int $siteId, ?Closure $closure = null): array
    {
        $query = $this->getBySiteIdQuery($siteId);
        if ((bool) $closure) {
            $closure($query);
        }

        $records = $query->get();

        return [
            'yesterday' => $this->getYesterdayRainfall($siteId),
            'week' => $this->getSevenDaysTotalRainfall($siteId),
            'records' => $records,
        ];
    }

    protected function getYesterdayRainfall(int $siteId): ?float
    {
        $yesterday = Carbon::yesterday()->toDateString();
        /** @var UdoseRecordTwentyFourHour $yesterdayRain */
        $yesterdayRain = $this->model()
            ->newQuery()
            ->select(['id', 'rainfall'])->where('site_id', $siteId)
            ->whereDate('message_date', $yesterday)
            ->first();

        return (float) optional($yesterdayRain)->rainfall;
    }

    protected function getSevenDaysTotalRainfall(int $siteId): ?float
    {
        $totalRainfall = $this->model()
            ->newQuery()->select(['id', 'rainfall'])->where('site_id', $siteId)
            ->whereDate('message_date', '>=', Carbon::now()->subDays(7)->toDateString())
            ->whereDate('message_date', '<=', Carbon::now()->toDateString())
            ->sum('rainfall');

        return $totalRainfall !== null && $totalRainfall !== 0 ? (float) $totalRainfall : null;
    }

    public function getRainFallByCustomerId(int $customerPropertyId, ?Closure $closure = null): Collection|array
    {
        $query = $this->model()->newQuery()
            ->select(['site_id', DB::raw('sum(rainfall) as rainfall')])
            ->groupBy(UdoseRecordTwentyFourHour::SITE_ID)
            ->whereRaw(' site_id in (SELECT id FROM sites WHERE customer_property_id = ?)', [$customerPropertyId]);
        if ($closure) {
            $closure($query);
        }

        return $query->with('site.device')->get();
    }

    public function getAggregateOfWaterFlowAndNutrientFlowByDate($startDate, $endDate, $creditType = null): Model|Builder|null
    {
        $query = $this->model()->newQuery()
            ->select(DB::raw('sum(water_flow) as total_water_flow, sum(nutrient_flow) as total_nutrient_flow'))
            ->join(DBTables::SITES, 'site_id', DBTables::SITES.'.id')
            ->where('message_date', '>=', $startDate)
            ->where('message_date', '<=', $endDate)
            ->whereNotIn(sprintf('%s.status', DBTables::SITES), [Status::TEST_SITE, Status::INACTIVE]);
        if ($creditType) {
            $query->join(DBTables::SITES, 'site_id', DBTables::SITES.'.id')
                ->where('credit_type', $creditType);
        }

        return $query->first();
    }
}
