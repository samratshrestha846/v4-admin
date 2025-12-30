<?php

namespace Modules\Site\Repositories\Site;

use App\Constants\ServiceTypeConstants;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Modules\Site\Models\SiteHealth;
use Modules\Site\Models\UdoseRecordFourHour;
use Modules\Site\Models\UdoseRecordHour;
use Modules\Site\Models\UdoseRecordSetting;
use Modules\Site\Repositories\Udose\UdoseRepository;
use stdClass;

/**
 * @SiteService
 */
class SiteService
{
    public function __construct(protected SiteRepository $repository, protected UdoseRepository $udoseRepository) {}

    /**
     * @return Collection|mixed
     */
    public function getList(Request $request)
    {
        return $this->repository->getAll($request);
    }

    public function getSiteDashboard(Request $request)
    {
        return $this->repository->getForDashboard($request);
    }

    public function getSiteDropdown(Request $request)
    {

        return $this->repository->getSiteListForDropdown($request);
    }

    public function getSiteListForMap(Request $request)
    {
        return $this->repository->getSiteListForMap($request);
    }

    /**
     * @return mixed
     */
    public function getUdoseSummary(Request $request, $id)
    {
        [$dateFrom, $dateTo] = $this->getDateFromRequest($request);

        return $this->repository->getDataForUdoseSummary($request, $id, $dateFrom, $dateTo);
    }

    protected function getDateFromRequest(Request $request): array
    {
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');

        if (! $dateFrom) {
            $dateFrom = Carbon::now()->subDays(3)->toDateString();
        }
        if (! $dateTo) {
            $dateTo = Carbon::now()->toDateTimeString();
        } else {
            $dateTo = Carbon::parse($dateTo);
            if ($dateTo->isToday()) {
                $dateTo = Carbon::now()->toDateTimeString();
            }
        }

        return [$dateFrom, $dateTo];
    }

    /**
     * @return stdClass
     */
    public function getBatterySolarVoltage(Request $request, $id)
    {
        [$dateFrom, $dateTo] = $this->getDateFromRequest($request);
        $data = new stdClass;
        $data->site = $this->repository->getById($id, ['id', 'name']);
        $data->health = $this->udoseRepository->getUdoseRecordByType(new SiteHealth, $id, $dateFrom, $dateTo);

        return $data;
    }

    /**
     * @return Model
     */
    public function getById($id, Request $request)
    {
        $site = $this->repository->getById($id);
        if ($request->has('with_relation')) {
            $site->load($request->get('with_relation'));
        }

        return $site;
    }

    /**
     * @return stdClass
     */
    public function getConductivitySummary(Request $request, $id)
    {
        [$dateFrom, $dateTo] = $this->getDateFromRequest($request);
        $udoseRecordFourHour = UdoseRecordFourHour::select('message_date', 'highest_conductivity',
            'lowest_conductivity')
            ->where('site_id', $id)
            ->where('message_date', '>=', $dateFrom)
            ->where('message_date', '<=', $dateTo)
            ->get();

        $setting = UdoseRecordSetting::select(
            'conductivity_skip_level',
            'conductivity_alarm_level',
        )->where('site_id', $id)->latest()->first();
        $data = new stdClass;
        $data->conductivity = $udoseRecordFourHour;
        $data->setting = $setting;
        $data->site = $this->repository->getById($id, ['id', 'name']);

        return $data;
    }

    /**
     * @return stdClass
     */
    public function getNutrientUsageSummary(Request $request, $id)
    {
        [$dateFrom, $dateTo] = $this->getDateFromRequest($request);
        $data = new stdClass;
        $data->nutrient = UdoseRecordFourHour::select('nutrient_tank_level', 'message_date')
            ->where('site_id', $id)
            ->where('message_date', '>=', $dateFrom)
            ->where('message_date', '<=', $dateTo)
            ->get();
        $data->site = $this->repository->getById($id, ['id', 'name']);

        return $data;
    }

    /**
     * @return stdClass
     */
    public function getUdoseRecordHours(Request $request, $id)
    {
        [$dateFrom, $dateTo] = $this->getDateFromRequest($request);
        $data = new stdClass;
        $data->hours = UdoseRecordHour::select('water_flow', 'nutrient_flow', 'status_code', 'message_date')
            ->where('site_id', $id)
            ->where('message_date', '>=', $dateFrom)
            ->where('message_date', '<=', $dateTo)
            ->get();
        $data->site = $this->repository->getById($id, ['id', 'name']);

        return $data;
    }

    public function getCreditType(): array
    {
        return ServiceTypeConstants::CREDIT_TYPE;
    }
}
