<?php

declare(strict_types=1);

namespace Modules\Device\Services;

use App\AppConstants;
use App\AwsWrapper;
use App\Constants\DBTables;
use App\Exceptions\CustomException;
use App\Http\Requests\Device\SiteLocationListRequestDTO;
use App\Models\Concerns\ColumnConstants\SiteLocationColumnConstant;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Auth\Models\User;
use Modules\Device\Constants\StockTypes;
use Modules\Device\Criterias\DeviceListCriteria;
use Modules\Device\Http\Requests\Device\DeviceExportFreshInstallationRequestDTO;
use Modules\Device\Http\Requests\Device\DeviceListRequestDTO;
use Modules\Device\Http\Requests\Device\DeviceRequestDTO;
use Modules\Device\Http\Requests\Device\DeviceStockRequestDTO;
use Modules\Device\Http\Resources\Device\DeviceResource;
use Modules\Device\Http\Resources\Device\DeviceShortResource;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceColumnConstant;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceConfigurationColumnConstant;
use Modules\Device\Models\Device;
use Modules\Device\Models\StockType;
use Modules\Device\Repositories\Device\DeviceRepositoryInterface;
use Modules\Device\Repositories\DeviceStock\DeviceStockInterface;
use Modules\Device\Repositories\StockType\StockTypeRepository;
use Modules\Site\Repositories\Site\SiteLocation\SiteLocationRepositoryInterface;
use Spatie\Tags\Tag;
use stdClass;

class DeviceRequestService extends BaseRequestService
{
    public function __construct(
        protected DeviceRepositoryInterface $deviceRepositoryInterface,
        protected Tag $tag,
        protected SiteLocationRepositoryInterface $siteLocationRepository,
        protected DeviceStockInterface $deviceStockInterface,
        protected StockTypeRepository $stockTypeRepository,
    ) {
        $this->jsonResource = new DeviceResource([]);
    }

    public function getList(DeviceListRequestDTO $deviceListRequestDTO): LengthAwarePaginator
    {
        return $this->paginationToResource(
            $this->deviceRepositoryInterface->getPaginated(
                $deviceListRequestDTO->pageSize,
                function ($builder) {
                    $builder->with([
                        'deviceConfiguration' => function ($query) {
                            $query->select(
                                DeviceConfigurationColumnConstant::ID,
                                DeviceConfigurationColumnConstant::NAME,
                                DeviceConfigurationColumnConstant::TYPE
                            );
                        },
                        'stockType',
                        'site',
                    ])->orderByDesc(DeviceColumnConstant::ID);
                },
                new DeviceListCriteria($deviceListRequestDTO)
            )
        );
    }

    public function getExportData(DeviceListRequestDTO $requestDTO): Builder
    {
        return $this->deviceRepositoryInterface->getExportQuery(
            function ($builder) use ($requestDTO) {
                $builder->where('created_at', '<=', $requestDTO->asOfDate)
                    ->with([
                        'site.latestSetting',
                        'tags',
                        'stockTypeHistory' => function ($query) use ($requestDTO) {
                            if ($requestDTO->asOfDate) {
                                $query->where('created_at', '<=', $requestDTO->asOfDate);
                            }
                            $query->latest();
                        },
                    ]);
            },
            new DeviceListCriteria($requestDTO)
        );
    }

    public function getDetail(int $id): Model|JsonResource
    {
        return $this->toJsonResource(
            $this->deviceRepositoryInterface->getFirstByKey(
                'id', $id, function ($builder) {
                    $builder->with([
                        'deviceConfiguration',
                        'stockType',
                        'site.location',
                        'stockTypeHistory',
                        'doserUsage',
                        'tags',
                        'udoseAgInstallations.customer',
                        'log' => function ($query) {
                            $query->with(['user'])->orderByDesc('id')->take(3);
                        },
                    ]);
                }
            )
        );
    }

    /**
     * @throws BindingResolutionException
     */
    public function updateLocation(int $deviceId): void
    {
        $device = $this->deviceRepositoryInterface->getById($deviceId);
        $payload = [
            'type' => 'device',
            'gateway_modem_number' => $device->getAttribute('gateway_modem_number'),
            'action' => 'update_location',
            'value' => 'update_location',
        ];

        App::make(AwsWrapper::class)->push(AppConstants::UDOSE_CHANGE_SETTING_KEY, $payload);
    }

    public function siteLocationFreshInstallationQuery(
        DeviceExportFreshInstallationRequestDTO $deviceExportFreshInstallationRequestDTO
    ): Builder {
        return $this->siteLocationRepository->getSiteLocationByActionQuery(
            SiteLocationColumnConstant::ACTION_INSTALLED,
            function (Builder $builder) use ($deviceExportFreshInstallationRequestDTO) {
                $builder->whereRaw(
                    '(SELECT count(id) from site_locations sl2 WHERE sl2.device_id = site_locations.device_id and sl2.id < site_locations.id) = 0'
                )->where(
                    'created_at',
                    '>=',
                    $deviceExportFreshInstallationRequestDTO->asOfDateFrom
                )->where(
                    'created_at',
                    '<=',
                    $deviceExportFreshInstallationRequestDTO->asOfDateTo
                )->whereNotNull(SiteLocationColumnConstant::DEVICE_ID)->whereHas('site', function (Builder $query) {
                    $query->where('status', '<>', 2);
                })->with(['site', 'device']);
            }
        );
    }

    public function siteLocationSwapOverQuery(
        DeviceExportFreshInstallationRequestDTO $deviceExportFreshInstallationRequestDTO
    ): Builder {
        return $this->siteLocationRepository->getSiteLocationByActionQuery(
            SiteLocationColumnConstant::ACTION_REMOVED,
            function (Builder $builder) use ($deviceExportFreshInstallationRequestDTO) {
                $builder->selectRaw(
                    sprintf(
                        "%s.*, ( SELECT id FROM %s AS sl WHERE `action` = '%s' AND sl.site_id = site_locations.site_id  AND  sl.id > site_locations.id LIMIT 1) as swapped_site_location_id",
                        DBTables::SITE_LOCATIONS,
                        DBTables::SITE_LOCATIONS,
                        SiteLocationColumnConstant::ACTION_INSTALLED
                    )
                );
                $builder->where(
                    'created_at',
                    '>=',
                    $deviceExportFreshInstallationRequestDTO->asOfDateFrom
                )->where(
                    'created_at',
                    '<=',
                    $deviceExportFreshInstallationRequestDTO->asOfDateTo
                )->whereHas('site', function (Builder $query) {
                    $query->where('status', '<>', 2);
                })->whereNotNull(SiteLocationColumnConstant::DEVICE_ID)->with(['site', 'device']);
            }
        );
    }

    public function getDeviceListForDropdown(DeviceListRequestDTO $deviceListRequestDTO
    ): AnonymousResourceCollection {
        return DeviceShortResource::collection(
            $this->deviceRepositoryInterface->getAll(
                function ($builder) {
                    $builder->select([
                        DeviceColumnConstant::ID,
                        DeviceColumnConstant::SERIAL_NUMBER,
                    ])->orderByDesc(DeviceColumnConstant::ID);
                },
                new DeviceListCriteria($deviceListRequestDTO)
            )
        );
    }

    /**
     * @throws CustomException
     */
    public function updateStock(DeviceStockRequestDTO $deviceStockRequestDTO, int $id): Model
    {
        return $this->dbTransaction(
            function () use ($deviceStockRequestDTO, $id) {
                /** @var StockType $stockType */
                $stockType = DB::table(DBTables::STOCK_TYPES)->find($deviceStockRequestDTO->stockTypeId);

                $deviceStockRequestDTO->deviceId = $id;

                $deviceStockRequestDTO->stockTypeName = $stockType->name;
                $deviceStockRequestDTO->statusUpdatedBy = $this->getStatusUpdatedBy();

                $this->deviceRepositoryInterface->update([
                    DeviceColumnConstant::STOCK_TYPE_ID => $deviceStockRequestDTO->stockTypeId,
                    DeviceColumnConstant::STATUS_UPDATED_BY => $deviceStockRequestDTO->statusUpdatedBy,
                ], $id);

                return $this->deviceStockInterface->create($deviceStockRequestDTO->toArray());
            }
        );
    }

    public function getStatusUpdatedBy(): object
    {
        /** @var User|null $authUser */
        $authUser = Auth::user();

        if (! $authUser) {
            return new stdClass;
        }

        $userObject = new stdClass;

        $userObject->id = $authUser->id;
        $userObject->first_name = $authUser->first_name;
        $userObject->last_name = $authUser->last_name;
        $userObject->email = $authUser->email;

        return $userObject;
    }

    /**
     * @throws CustomException
     */
    public function update(DeviceRequestDTO $deviceCreateRequestDTO, array $tagIds, int $id)
    {
        return $this->dbTransaction(
            function () use ($id, $deviceCreateRequestDTO, $tagIds) {
                /** @var Device $device */
                $device = $this->deviceRepositoryInterface->update($deviceCreateRequestDTO->toArray(), $id);
                $existingTags = $this->tag->find($tagIds);

                $device->syncTags($existingTags);

                return $device;
            }
        );
    }

    /**
     * @throws CustomException
     */
    public function create(DeviceRequestDTO $deviceCreateRequestDTO, $tagIds)
    {
        return $this->dbTransaction(
            function () use ($deviceCreateRequestDTO, $tagIds) {
                /** @var Device $device */
                $device = $this->deviceRepositoryInterface->create($deviceCreateRequestDTO->toArray());
                $existingTags = $this->tag->find($tagIds);
                $device->syncTags($existingTags);

                return $device;
            }
        );
    }

    public function countByStockType(): Collection|array
    {
        /** @var Collection $deviceCounts */
        $deviceCounts = $this->deviceRepositoryInterface->getDeviceCountByStockType();
        $stockTypes = $this->stockTypeRepository->getAll();
        $stockTypes->each(function (StockType $stockType) use ($deviceCounts) {
            $deviceCount = $deviceCounts->where('stock_type_id', $stockType->id)->first();
            if (! $deviceCount) {
                $deviceCounts->push([
                    'device_count' => 0,
                    'stock_type_id' => (int) $stockType->id,
                    'stock_type' => $stockType,
                ]);
            } else {
                $deviceCount->stock_type = $stockType;
            }
        });

        return $deviceCounts;
    }

    public function deviceLogs(SiteLocationListRequestDTO $listRequestDTO): LengthAwarePaginator
    {
        return $this->siteLocationRepository->getPaginated(pageSize: $listRequestDTO->pageSize);
    }

    public function getDeviceCounts(): array
    {
        $deviceCount = $this->deviceRepositoryInterface->getDeviceCountByStockType();
        $installedDevices = $deviceCount->where('stock_type_name', StockTypes::INSTALLED)->first()?->device_count ?? 0;
        $readyDevices = $deviceCount->where('stock_type_name', StockTypes::READY)->first()?->device_count ?? 0;

        return ['installed' => $installedDevices,
            'ready' => $readyDevices,
            'others' => $deviceCount->sum('device_count') - ($installedDevices + $readyDevices),
        ];
    }
}
