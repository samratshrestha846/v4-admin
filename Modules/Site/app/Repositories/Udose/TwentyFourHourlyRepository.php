<?php

namespace Modules\Site\Repositories\Udose;

use App\Repositories\BaseRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Site\Models\UdoseRecordTwentyFourHour;

/**
 * @TwentyFourHourlyRepository
 */
class TwentyFourHourlyRepository extends BaseRepository
{
    public function __construct(UdoseRecordTwentyFourHour $model)
    {
        parent::__construct($model);
    }

    public function getRainfall(Request $request, int $siteId): array
    {
        [$dateTo, $dateFrom] = get_date_from_request($request, 15);

        $records = $this->model->newQuery()->select(['id', 'rainfall', 'message_date'])
            ->where('site_id', $siteId)
            ->whereBetween('message_date', [$dateFrom, $dateTo])
            ->get();

        return [
            'yesterday' => $this->getYesterdayRainfall($siteId),
            'week' => $this->getSevenDaysTotalRainfall($siteId),
            'records' => $records,
        ];
    }

    /**
     * @return mixed
     */
    public function get(Request $request, $siteId)
    {
        $dateFrom = $request->get('start_date');
        $dateTo = $request->get('end_date');

        return $this->model->select(DB::raw('id, water_flow , CASE 
                                    WHEN guessed_nutrient_flow IS NOT null THEN guessed_nutrient_flow
                                ELSE nutrient_flow
                            END as nutrient_flow,
                            message_date'))
            ->where('site_id', $siteId)
            ->whereDate('message_date', '>=', $dateFrom)
            ->whereDate('message_date', '<=', $dateTo)
            ->get();
    }

    protected function getYesterdayRainfall(int $siteId): ?float
    {
        $yesterday = Carbon::yesterday()->toDateString();
        /** @var UdoseRecordTwentyFourHour $yesterdayRain */
        $yesterdayRain = $this->model->newQuery()->select('id', 'rainfall')->where('site_id', $siteId)
            ->whereDate('message_date', $yesterday)
            ->first();

        return (float) optional($yesterdayRain)->rainfall;
    }

    protected function getSevenDaysTotalRainfall(int $siteId): ?float
    {
        $totalRainfall = $this->model->newQuery()->select('id', 'rainfall')->where('site_id', $siteId)
            ->whereDate('message_date', '>=', Carbon::now()->subDays(7)->toDateString())
            ->whereDate('message_date', '<=', Carbon::now()->toDateString())
            ->sum('rainfall');

        return $totalRainfall !== null && $totalRainfall !== 0 ? (float) $totalRainfall : null;
    }
}
