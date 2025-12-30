<?php

namespace Modules\Site\Services\RequestServices;

use App\Constants\Constants;
use App\Constants\Status;
use App\Criterias\UBotSiteListCriteria;
use App\Exceptions\CustomException;
use App\Http\Requests\TankSetting\TankSettingRequestDTO;
use App\Models\Concerns\ColumnConstants\RainfallColumnConstant;
use App\Models\Concerns\ColumnConstants\TankSettingColumnConstant;
use App\Models\Concerns\ColumnConstants\UbotRecordHourColumnConstant;
use App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant;
use App\Repositories\Rainfall\RainfallRepositoryInterface;
use App\Repositories\TankSetting\TankSettingInterface;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Site\Http\Requests\UbotSite\UbotSiteListRequestDTO;
use Modules\Site\Http\Requests\UbotSite\UBotSiteRequestDTO;
use Modules\Site\Http\Responses\UBotSite\UbotSiteResource;
use Modules\Site\Http\Responses\UdoseSites\SiteShortResource;
use Modules\Site\Models\Site;
use Modules\Site\Models\UBotSite;
use Modules\Site\Repositories\Site\UBotSite\UBotSiteRepositoryInterface;
use Modules\Site\Repositories\UBotRecordHour\UBotRecordHourRepositoryInterface;

class UBotSiteService extends BaseRequestService
{
    public function __construct(
        protected UBotSiteRepositoryInterface $ubotSiteRepository,
        protected TankSettingInterface $tankSettingRepository,
        protected UBotRecordHourRepositoryInterface $ubotRecordHourRepository,
        protected RainfallRepositoryInterface $rainfallRepository,
    ) {
        $this->jsonResource = new UbotSiteResource([]);
    }

    public function list(UbotSiteListRequestDTO $requestDTO): LengthAwarePaginator
    {
        return $this->paginationToResource(
            $this->ubotSiteRepository->getPaginated(
                $requestDTO->pageSize,
                function (Builder $builder) {
                    $builder->with(['tankSetting', 'device', 'latestUbotRecordHour'])
                        ->where('sites.installation_type', Constants::CONFIGURATION_UBOT)
                        ->orderByDesc('id');
                },
                new UBotSiteListCriteria($requestDTO)
            )
        );
    }

    public function show(Request $request, int $id): Model|JsonResource
    {
        $ubotSite = $this->ubotSiteRepository->getById($id);

        $ubotSite->load([
            'tankSetting',
            'device',
            'latestUbotRecordHour',
            'device.stockType',
            'customerProperty.region',
            'customerProperty',
            'customerProperty.customer',
            'customerProperty.managers' => function ($builder) {
                $builder->orderBy('first_name');
            },
        ]);

        return $this->toJsonResource($ubotSite);
    }

    public function dropdown(Request $request): Collection|array|\Illuminate\Support\Collection
    {
        return $this->collectionToResource(
            $this->ubotSiteRepository->getAll(function (Builder $builder) {
                $builder->where(SiteColumnConstant::STATUS, Status::ACTIVE)
                    ->where(SiteColumnConstant::INSTALLATION_TYPE, Constants::CONFIGURATION_UBOT);
            }),
            new SiteShortResource([])
        );
    }

    /**
     * @throws CustomException
     */
    public function create(UBotSiteRequestDTO $ubotRequestDTO, TankSettingRequestDTO $tankSettingDTO): Model|JsonResource
    {
        return $this->dbTransaction(
            function () use ($ubotRequestDTO, $tankSettingDTO) {
                /** @var Site $site */
                $site = $this->ubotSiteRepository->create($ubotRequestDTO->toArray());
                $attributes = $tankSettingDTO->toArray();
                $attributes[TankSettingColumnConstant::SITE_ID] = $site->id;
                $this->tankSettingRepository->create($attributes);

                // Fire event after ubot site is created

                return $site->load('tankSetting');
            }
        );
    }

    /**
     * @throws CustomException
     */
    public function update(UBotSiteRequestDTO $ubotSiteRequestDTO, TankSettingRequestDTO $tankSettingRequestDTO, int $id)
    {
        return $this->dbTransaction(
            function () use ($ubotSiteRequestDTO, $tankSettingRequestDTO, $id) {
                /** @var UBotSite $site */
                $site = $this->ubotSiteRepository->update($ubotSiteRequestDTO->toArray(), $id);

                if ($site->tankSetting()->exists()) {
                    $site->tankSetting()->update($tankSettingRequestDTO->toArray());
                }

                // Fire event after ubot site is updated

                return $site->load('tankSetting')->refresh();
            });
    }

    public function getUbotSummary(Request $request, int $id): Collection
    {
        [$dateTo, $dateFrom] = get_date_from_request($request, 14);

        return $this->ubotRecordHourRepository->getAllByKey(
            key: UbotRecordHourColumnConstant::SITE_ID,
            value: $id,
            closure: function (Builder $builder) use ($dateFrom, $dateTo) {
                $builder->select([
                    'id',
                    UbotRecordHourColumnConstant::SITE_ID,
                    UbotRecordHourColumnConstant::PRESSURE_READING,
                    UbotRecordHourColumnConstant::TANK_LEVEL,
                    UbotRecordHourColumnConstant::BATTERY_VOLTAGE,
                    UbotRecordHourColumnConstant::SOLAR_VOLTAGE,
                    UbotRecordHourColumnConstant::RAINFALL,
                    UbotRecordHourColumnConstant::MESSAGE_DATE,
                ])->whereBetween(UbotRecordHourColumnConstant::MESSAGE_DATE, [$dateFrom, $dateTo])
                    ->orderBy(UbotRecordHourColumnConstant::MESSAGE_DATE);
            });
    }

    public function getUbotCumulativeRainfall(Request $request, int $id): Collection
    {
        [$dateTo, $dateFrom] = get_date_from_request($request);

        return $this->rainfallRepository->getAllByKey(
            key: RainfallColumnConstant::SITE_ID,
            value: $id,
            closure: function (Builder $builder) use ($dateFrom, $dateTo) {
                $builder->select([
                    'id',
                    RainfallColumnConstant::RAINFALL,
                    RainfallColumnConstant::DATE,
                ])->whereBetween(RainfallColumnConstant::DATE, [$dateFrom, $dateTo])
                    ->orderBy(RainfallColumnConstant::DATE);
            });
    }

    public function getUbotHourlyRainfall(Request $request, int $id): Collection
    {
        [$dateTo, $dateFrom] = get_date_from_request($request);

        return $this->ubotRecordHourRepository->getAllByKey(
            key: UbotRecordHourColumnConstant::SITE_ID,
            value: $id,
            closure: function (Builder $builder) use ($dateFrom, $dateTo) {
                $builder->select([
                    'id',
                    UbotRecordHourColumnConstant::RAINFALL,
                    UbotRecordHourColumnConstant::MESSAGE_DATE,
                ])->whereBetween(UbotRecordHourColumnConstant::MESSAGE_DATE, [$dateFrom, $dateTo])
                    ->orderBy(UbotRecordHourColumnConstant::MESSAGE_DATE);
            });
    }
}
