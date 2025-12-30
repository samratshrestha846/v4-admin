<?php

namespace Modules\Site\Services\RequestServices;

use App\Constants\Constants;
use App\Constants\Status;
use App\Criterias\UDoseSiteDashboardListCriteria;
use App\Criterias\UdoseSiteDropdownCriteria;
use App\Criterias\UDoseSiteListCriteria;
use App\Events\SiteCreated;
use App\Events\SiteUpdated;
use App\Exceptions\CustomException;
use App\Http\Requests\HealthCheck\HealthCheckSettingsDTO;
use App\Http\Resources\ServiceLog\ServiceLogResource;
use App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant;
use App\Repositories\ServiceLog\ServiceLogRepositoryInterface;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Modules\Device\Http\Requests\Device\DeviceExportFreshInstallationRequestDTO;
use Modules\Site\Http\Requests\SiteAnimalDemographicsDTO;
use Modules\Site\Http\Requests\SiteCreateRequestDTO;
use Modules\Site\Http\Requests\UDoseSite\UDoseSiteDashboardListRequestDTO;
use Modules\Site\Http\Requests\UDoseSite\UdoseSiteDropdownListDTO;
use Modules\Site\Http\Requests\UDoseSite\UDoseSiteListRequestDTO;
use Modules\Site\Http\Responses\UdoseSites\SiteResource;
use Modules\Site\Http\Responses\UdoseSites\SiteShortResource;
use Modules\Site\Http\Responses\UdoseSites\UdoseDetailResource;
use Modules\Site\Models\Concerns\SiteAnimalDemographicColumnConstant;
use Modules\Site\Models\Site;
use Modules\Site\Models\UDoseSite;
use Modules\Site\Repositories\Site\UDoseSiteRepositoryInterface;
use Modules\Site\Repositories\SiteFollowUp\SiteFollowUpRepositoryInterface;
use Modules\Site\Repositories\Udose\SiteHealth\SiteHealthRepositoryInterface;
use Modules\Site\Repositories\Udose\UDoseRecord\UDoseRecordAlarmRepositoryInterface;
use Modules\Site\Repositories\Udose\UDoseRecord\UDoseRecordFourHourRepositoryInterface;
use Modules\Site\Repositories\Udose\UDoseRecord\UDoseRecordHourRepositoryInterface;
use Modules\Site\Repositories\Udose\UDoseRecord\UDoseRecordSettingRepositoryInterface;
use Modules\Site\Repositories\Udose\UDoseRecord\UDoseTwentyFourHourlyRepositoryInterface;
use stdClass;

class UDoseSiteService extends BaseRequestService
{
    public function __construct(
        protected UDoseSiteRepositoryInterface $uDoseSiteRepository,
        protected UDoseRecordFourHourRepositoryInterface $uDoseRecordFourHourRepository,
        protected UDoseRecordSettingRepositoryInterface $uDoseRecordSettingRepository,
        protected UDoseRecordHourRepositoryInterface $UDoseRecordHourRepository,
        protected SiteHealthRepositoryInterface $siteHealthRepository,
        protected UDoseTwentyFourHourlyRepositoryInterface $twentyFourHourlyRepository,
        protected UDoseRecordAlarmRepositoryInterface $uDoseRecordAlarmRepository,
        protected SiteFollowUpRepositoryInterface $siteFollowUpRepositoryInterface,
        protected ServiceLogRepositoryInterface $serviceLogRepositoryInterface
    ) {
        $this->jsonResource = new SiteResource([]);
    }

    public function list(UDoseSiteListRequestDTO $uDoseSiteListRequestDTO
    ): LengthAwarePaginator {
        return $this->paginationToResource(
            $this->uDoseSiteRepository->getPaginated(
                $uDoseSiteListRequestDTO->pageSize,
                function (Builder $query) {
                    $query->with([
                        'device',
                        'latestSetting' => function ($query) {
                            $query->select([
                                'id',
                                'supplement_id',
                                'message_date',
                                'target_dose',
                                'trigger_point',
                                'external_device_id',
                                'udose_record_settings.site_id',
                            ]);
                        },
                        'latestUdoseRecordFourHour' => function ($query) {
                            $query->select([
                                'id',
                                'tank_level_percent',
                                'nutrient_tank_level',
                                'udose_record_four_hours.site_id',
                            ]);
                        },
                        'latestUdoseRecordAlarm.alarmType',
                        'siteSupplement.supplement',
                        'siteSupplement.nutrients.supplement',
                    ])
                        ->where('sites.installation_type', Constants::CONFIGURATION_UDOSE)
                        ->withAvg('udoseRecordTwentyFourHoursAverage', 'nutrient_flow');
                },
                new UDoseSiteListCriteria($uDoseSiteListRequestDTO)
            )
        );
    }

    /**
     * @throws CustomException
     */
    public function update(SiteCreateRequestDTO $requestDTO, int $id): mixed
    {
        return $this->dbTransaction(function () use ($requestDTO, $id) {
            /** @var Site $oldSite */
            $oldSite = $this->uDoseSiteRepository->getById($id);
            $clonedSite = clone $oldSite;
            /** @var Site $site */
            $site = $this->uDoseSiteRepository->updateWithOutFetching($requestDTO->toArray(), $clonedSite);
            event(new SiteUpdated($site, $oldSite, Auth::user()));

            $this->updateSiteSettings($site);
            $this->createOrUpdateSiteAnimalDemographics($site);

            return $this->toJsonResource($site);
        });
    }

    public function getById(int $id, $dateFrom = null, $dateTo = null): JsonResource
    {
        $udoseSite = $this->uDoseSiteRepository->getById($id);

        $udoseSite->load([
            'latestUdoseRecordAlarm',
            'siteSupplement.supplement',
            'siteSupplement.nutrients.supplement',
            'device',
        ]);

        return UdoseDetailResource::make($udoseSite);
    }

    private function updateSiteSettings(Site $site): void
    {
        if (request()->has('site_settings')) {
            $siteSettings = request()->input('site_settings', []);
            if (empty($siteSettings)) {
                $site->siteSettings()->delete();

                return;
            }
            if (is_array($siteSettings)) {
                foreach ($siteSettings as $siteSetting) {
                    $site->siteSettings()->updateOrCreate(['key' => $siteSetting['key'], 'site_id' => $site->id],
                        ['value' => $siteSetting['value']]);
                }
                $keysOnly = Arr::pluck($siteSettings, 'key');
                $site->siteSettings()
                    ->whereNotIn('key', $keysOnly)->delete();
            }
        }
    }

    private function createOrUpdateSiteAnimalDemographics(Site $site): void
    {
        if (request()->has('site_animal_demographics')) {
            $siteAnimalDemographic = request()->input('site_animal_demographics', []);
            if (empty($siteAnimalDemographic)) {
                $site->siteAnimalDemographics()->delete();

                return;
            }
            if (is_array($siteAnimalDemographic) && isset($siteAnimalDemographic['animal_category'])) {
                $data = [
                    SiteAnimalDemographicColumnConstant::SITE_ID => $site->id,
                    SiteAnimalDemographicColumnConstant::ANIMAL_CATEGORY => $siteAnimalDemographic['animal_category'],
                    SiteAnimalDemographicColumnConstant::HEAD_COUNT => $siteAnimalDemographic['head_count'] ?? null,
                    SiteAnimalDemographicColumnConstant::AGE => $siteAnimalDemographic['age'] ?? null,
                ];
                /** @var UDoseSite $site */
                $site->siteAnimalDemographics()
                    ->updateOrCreate(
                        [SiteAnimalDemographicColumnConstant::SITE_ID => $site->id],
                        $data
                    );
            }
        }
    }

    /**
     * @throws CustomException
     */
    public function updateSiteAnimalDemographics(SiteAnimalDemographicsDTO $requestDTO, int $id): mixed
    {
        return $this->dbTransaction(function () use ($requestDTO, $id) {
            /** @var Site $site */
            $site = $this->uDoseSiteRepository->getById($id);
            $siteAnimalDemographicData = $requestDTO->toArray();

            return $site->siteAnimalDemographics()
                ->updateOrCreate(
                    [SiteAnimalDemographicColumnConstant::SITE_ID => $id],
                    $siteAnimalDemographicData
                );
        });
    }

    public function export(Request $request): Collection
    {
        return $this->uDoseSiteRepository->getAll(
            function (Builder $query) use ($request) {
                $query->filter($request)
                    ->with(['device', 'latestSetting', 'latestUdoseRecordFourHour'])
                    ->withAvg('udoseRecordTwentyFourHoursAverage as avg_nutrient_flow', 'nutrient_flow');
            },
        );
    }

    public function dropdown(UdoseSiteDropdownListDTO $requestDto): Collection|array|\Illuminate\Support\Collection
    {
        return $this->collectionToResource(
            $this->uDoseSiteRepository->getAll(
                closure: function (Builder $builder) {
                    $builder->where(SiteColumnConstant::INSTALLATION_TYPE, Constants::CONFIGURATION_UDOSE)
                        ->with('device');
                },
                criterias: new UdoseSiteDropdownCriteria($requestDto)
            ),
            new SiteShortResource([])
        );
    }

    public function getUdoseSummary($id, $dateFrom, $dateTo): mixed
    {
        return $this->uDoseSiteRepository->getDataForUdoseSummary($id, $dateFrom, $dateTo);
    }

    public function getBatterySolarVoltage($id, $dateFrom, $dateTo): stdClass
    {
        $data = new stdClass;

        $data->site = $this->uDoseSiteRepository->getFirstByKey(
            'id', $id,
            function ($builder) {
                $builder->select(['id', 'name']);
            }
        );

        $data->health = $this->siteHealthRepository->getAllBySiteId(
            $id,
            function (Builder $builder) use ($dateFrom, $dateTo) {
                $builder->where('message_date', '>=', $dateFrom)
                    ->where(
                        'message_date',
                        '<=',
                        $dateTo
                    )->orderBy('id', 'ASC');
            }
        );

        return $data;
    }

    public function getConductivity($id, $dateFrom, $dateTo): stdClass
    {
        $udoseRecordFourHour = $this->uDoseRecordFourHourRepository->getAll(
            function (Builder $builder) use ($id, $dateFrom, $dateTo) {
                $builder
                    ->select([
                        'message_date',
                        'highest_conductivity',
                        'lowest_conductivity',
                    ])
                    ->where('site_id', $id)
                    ->where('message_date', '>=', $dateFrom)
                    ->where('message_date', '<=', $dateTo);
            }
        );

        $setting = $this->uDoseRecordSettingRepository->getLatestBySiteId(
            $id,
            function (Builder $builder) {
                $builder->select([
                    'conductivity_skip_level',
                    'conductivity_alarm_level',

                ]);
            }
        );

        $data = new stdClass;
        $data->conductivity = $udoseRecordFourHour;
        $data->setting = $setting;

        $data->site = $this->uDoseSiteRepository->getFirstByKey(
            'id', $id,
            function ($builder) {
                $builder->select(['id', 'name']);
            }
        );

        return $data;
    }

    public function getNutrientUsageSummary($id, $dateFrom, $dateTo): stdClass
    {
        $data = new stdClass;
        $data->nutrient = $this->uDoseRecordFourHourRepository->getAll(
            function (Builder $builder) use ($id, $dateFrom, $dateTo) {
                $builder->select(['nutrient_tank_level', 'message_date'])
                    ->where('site_id', $id)
                    ->where('message_date', '>=', $dateFrom)
                    ->where('message_date', '<=', $dateTo);
            }
        );
        $data->site = $this->uDoseSiteRepository->getFirstByKey(
            'id', $id,
            function ($builder) {
                $builder->select(['id', 'name']);
            }
        );

        return $data;
    }

    public function getUDoseRecordHour($id, $dateFrom, $dateTo): stdClass
    {
        $data = new stdClass;
        $data->hours = $this->UDoseRecordHourRepository->getAllBySiteId(
            $id,
            function (Builder $builder) use ($dateFrom, $dateTo) {
                $builder
                    ->select(['water_flow', 'nutrient_flow', 'status_code', 'message_date'])
                    ->where('message_date', '>=', $dateFrom)
                    ->where('message_date', '<=', $dateTo);
            }
        );

        $data->site = $this->uDoseSiteRepository->getFirstByKey(
            'id', $id,
            function ($builder) {
                $builder->select(['id', 'name']);
            }
        );

        return $data;
    }

    public function getUDoseSetting(int $siteId): Model|Builder|null
    {
        return $this->uDoseRecordSettingRepository->getLatestBySiteId($siteId);
    }

    public function suppUsageForecast(int $siteId): array
    {
        return $this->uDoseSiteRepository->suppUsageForecast($siteId);
    }

    public function kpi(string $asOfDateFrom, string $asOfDateTo, ?string $creditType = ''): array
    {
        $twentyFourRecords = $this->twentyFourHourlyRepository->getAggregateOfWaterFlowAndNutrientFlowByDate(
            $asOfDateFrom,
            $asOfDateTo,
            $creditType
        );
        $uDoseRecordAlarm = $this->uDoseRecordAlarmRepository->getCountOfAlarmsByDate(
            $asOfDateFrom,
            $asOfDateTo,
            $creditType
        );

        return [
            'total_water_flow' => (int) $twentyFourRecords->getAttribute('total_water_flow'),
            'total_nutrient_flow' => (int) $twentyFourRecords->getAttribute('total_nutrient_flow'),
            'total_alarmed_sites' => (int) $uDoseRecordAlarm->getAttribute('total_alarmed_site'),
            'total_alarms' => (int) $uDoseRecordAlarm->getAttribute('total_alarms'),
        ];
    }

    public function getSiteFreshInstallation(
        DeviceExportFreshInstallationRequestDTO $deviceExportFreshInstallationRequestDTO
    ): Builder {
        return $this->uDoseSiteRepository->getAllQueryByDates(
            $deviceExportFreshInstallationRequestDTO->asOfDateFrom,
            $deviceExportFreshInstallationRequestDTO->asOfDateTo
        )
            ->where('status', Status::ACTIVE)->with('device');
    }

    public function showHealthCheck(int $siteId): Model
    {
        return $this->uDoseSiteRepository->getFirstByKey(
            'id',
            $siteId,
            function ($builder) {
                $builder->select(['id'])
                    ->with(
                        ['latestSiteHealthCheckResult:site_health_check_results.site_id,health_status,health_message,created_at,updated_at']
                    );
            }
        );
    }

    /**
     * @throws CustomException
     */
    public function storeHealthCheckSettings(int $siteId, HealthCheckSettingsDTO $requestDTO)
    {
        return $this->dbTransaction(function () use ($requestDTO, $siteId) {
            /** @var UDoseSite $site */
            $site = $this->uDoseSiteRepository->getById($siteId);

            return $site->healthCheckConfiguration()->updateOrCreate(
                ['site_id' => $site->id],
                $requestDTO->toArray()
            );
        });
    }

    /**
     * @throws CustomException
     */
    public function create(SiteCreateRequestDTO $requestDTO): mixed
    {
        return $this->dbTransaction(function () use ($requestDTO) {
            /** @var Site $site */
            $site = $this->uDoseSiteRepository->create($requestDTO->toArray());
            event(new SiteCreated($site, Auth::user()));

            $this->createSiteSettings($site);
            $this->createOrUpdateSiteAnimalDemographics($site);

            return $this->toJsonResource($site);
        });
    }

    /**
     * TODO need to move to request or dto
     */
    private function createSiteSettings(Site $site): void
    {
        if (request()->has('site_settings')) {
            $siteSettings = request()->input('site_settings', []);
            if (is_array($siteSettings)) {
                foreach ($siteSettings as $siteSetting) {
                    $site->siteSettings()->updateOrCreate(['key' => $siteSetting['key'], 'site_id' => $site->id],
                        ['value' => $siteSetting['value']]);
                }
            }
        }
    }

    public function showHealthCheckSettings(int $siteId): Model
    {
        return $this->uDoseSiteRepository->getFirstByKey(
            'id',
            $siteId,
            function ($builder) {
                $builder->select(['id'])->with(['healthCheckConfiguration']);
            }
        );
    }

    public function dashboardList(UDoseSiteDashboardListRequestDTO $requestDTO
    ): \Illuminate\Pagination\LengthAwarePaginator {
        return $this->uDoseSiteRepository->getPaginated(
            $requestDTO->pageSize,
            null,
            new UDoseSiteDashboardListCriteria($requestDTO)
        );
    }

    public function siteFollowUps(Request $request, int $id): LengthAwarePaginator
    {
        $pageSize = $request->input('pageSize', 5);

        return $this->siteFollowUpRepositoryInterface->getPaginated(
            pageSize: $pageSize,
            closure: function (Builder $query) use ($id) {
                $query->where('site_id', $id)->orderByDesc('id');
            }
        );
    }

    public function siteFollowUpDetails(int $siteId, int $followUpId): Model
    {
        /** @var UDoseSite $udoseSite */
        $udoseSite = $this->uDoseSiteRepository->getById($siteId);

        return $this->siteFollowUpRepositoryInterface->getFirstByKey(
            'id',
            $followUpId,
            function ($query) use ($udoseSite) {
                $query->where('site_id', $udoseSite->id);
            }
        );
    }

    public function serviceLogs(Request $request, int $id): LengthAwarePaginator
    {
        $pageSize = $request->input('pageSize', 5);

        $serviceLogCollections = $this->serviceLogRepositoryInterface->getPaginated(
            pageSize: $pageSize,
            closure: function (Builder $query) use ($id) {
                $query->with(['maintainer'])
                    ->where('site_id', $id)
                    ->orderByDesc('id');
            }
        );

        $serviceLogCollections->setCollection(
            $this->paginationItemsToResource(
                $serviceLogCollections->items(),
                new ServiceLogResource([])
            )
        );

        return $serviceLogCollections;
    }

    public function serviceLogDetails(Request $request, int $siteId, int $serviceLogId): Model
    {
        /** @var UDoseSite $udoseSite */
        $udoseSite = $this->uDoseSiteRepository->getById($siteId);

        return $this->serviceLogRepositoryInterface->getFirstByKey(
            'id',
            $serviceLogId,
            function ($query) use ($udoseSite) {
                $query->where('site_id', $udoseSite->id);
            }
        );
    }

    /**
     * @throws CustomException
     */
    public function updatePatch(array $validated, int $id): mixed
    {
        return $this->dbTransaction(function () use ($validated, $id) {
            /** @var Site $oldSite */
            $oldSite = $this->uDoseSiteRepository->getById($id);
            $clonedSite = clone $oldSite;
            /** @var Site $site */
            $site = $this->uDoseSiteRepository->updateWithOutFetching($validated, $clonedSite);
            event(new SiteUpdated($site, $oldSite, Auth::user()));

            return $this->toJsonResource($site);
        });
    }
}
