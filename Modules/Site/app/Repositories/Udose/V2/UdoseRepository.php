<?php

namespace Modules\Site\Repositories\Udose\V2;

use App\Constants\Constants;
use App\Repositories\BaseRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\Site\Models\Site;
use Modules\Site\Repositories\Site\V2\SiteRepository;

class UdoseRepository extends BaseRepository implements UdoseInterface
{
    public function __construct(protected Site $site, protected SiteRepository $siteRepository)
    {
        parent::__construct($site);
    }

    public function getList($request): LengthAwarePaginator
    {
        $sortParameter = $request->get('sort');
        $model = $this->model->newQuery();
        $model = $model->with([
            'device',
            'latestSetting' => function ($query) {
                $query->select([
                    'id',
                    'supplement_id',
                    'message_date',
                    'target_dose',
                    'trigger_point',
                    'udose_record_settings.site_id',
                ]);
            },
            'latestFourHour' => function ($query) {
                $query->select([
                    'id',
                    'tank_level_percent',
                    'nutrient_tank_level',
                    'udose_record_four_hours.site_id',
                ]);
            },
        ])
            ->where('sites.installation_type', Constants::CONFIGURATION_UDOSE)
            ->withAvg('udoseRecordTwentyFourHoursAverage', 'nutrient_flow')
            ->filter($request);

        if (! empty($request->get('with'))) {
            if ($request->get('with') === 'twenty_four_hours_graph') {
                $model = $model->with([
                    'udoseRecordTwentyFourHours' => function ($query) {
                        $query->where('udose_record_twenty_four_hours.message_date', '>=', now()->subDays(7));
                    },
                ]);
            }
        }

        if (str_starts_with($sortParameter, 'device')) {
            $model = $model->leftJoin('devices', 'sites.device_id', '=', 'devices.id');
        }

        if (str_starts_with($sortParameter, 'latest_setting')) {
            $model = $model->leftJoin('udose_record_settings as latestSetting', function ($join) {
                $join->on('latestSetting.site_id', '=', 'sites.id')
                    ->whereRaw('latestSetting.id IN (SELECT MAX(id) FROM udose_record_settings GROUP BY site_id)');
            });
        }

        if (str_starts_with($sortParameter, 'nutrient_level')) {
            $model = $model->leftJoin('udose_record_four_hours as latestFourHour', function ($join) {
                $join->on('latestFourHour.site_id', '=', 'sites.id')
                    ->whereRaw('latestFourHour.id IN (SELECT MAX(id) FROM udose_record_four_hours GROUP BY site_id)');
            });
        }

        $model = $this->siteRepository->sortModel($request, $model);
        $model = $this->siteRepository->searchModel($request, $model);

        return $model->paginate($request->input('page_size', Constants::DEFAULT_PAGE_SIZE));
    }
}
