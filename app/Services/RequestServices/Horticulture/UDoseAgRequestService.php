<?php

namespace App\Services\RequestServices\Horticulture;

use App\Constants\Status;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\Device\Constants\StockTypes;
use Modules\Device\Repositories\Device\DeviceRepositoryInterface;
use Modules\Device\Repositories\StockType\StockTypeRepository;
use Modules\Horticulture\Http\Requests\UdoseAg\UDoseAgListRequestDTO;
use Modules\Horticulture\Http\Requests\UdoseAg\UDoseAgRequestDTO;
use Modules\Horticulture\Http\Resources\UDoseAgResource;
use Modules\Horticulture\Models\Concerns\Criterias\UDoseAgListCriteria;
use Modules\Horticulture\Models\UDoseAg;
use Modules\Horticulture\Repositories\UDoseAgRepositoryInterface;

class UDoseAgRequestService extends BaseRequestService
{
    public function __construct(
        private readonly UDoseAgRepositoryInterface $agRepository,
        private readonly StockTypeRepository $stockTypeRepository,
        private readonly DeviceRepositoryInterface $deviceRepository,
    ) {
        $this->jsonResource = new UDoseAgResource([]);
    }

    public function getList(UDoseAgListRequestDTO $agListRequestDTO): LengthAwarePaginator
    {
        return $this->paginationToResource(
            $this->agRepository->getPaginated(
                $agListRequestDTO->pageSize,
                function (Builder $builder) {
                    $builder->where('status', '<>', Status::TEST_SITE)
                        ->with('device', 'customer')
                        ->orderBy('id', 'desc');
                },
                new UDoseAgListCriteria($agListRequestDTO)
            )
        );
    }

    public function create(UDoseAgRequestDTO $requestDTO): Model|JsonResource
    {
        $usodeAg = $this->dbTransaction(function () use ($requestDTO) {
            /** @var UDoseAg $udoseAg */
            $udoseAg = $this->agRepository->create($requestDTO->toArray());
            if ($udoseAg->device_id) {
                $this->updateAssociatedDeviceAsInstalled($udoseAg, StockTypes::INSTALLED);
            }

            return $udoseAg;
        });

        return $this->toJsonResource($usodeAg);
    }

    private function updateAssociatedDeviceAsInstalled(UDoseAg $UDoseAg, $stockTypeName): void
    {
        $stockType = $this->stockTypeRepository->getFirstByKey('name', $stockTypeName);
        $UDoseAg->device()->update(['stock_type_id' => $stockType->id]);
    }

    public function update(UDoseAgRequestDTO $agRequestDTO, int $id): Model|JsonResource
    {
        $udoseAg = $this->dbTransaction(function () use ($agRequestDTO, $id) {
            /** @var UDoseAg $udoseAg */
            $udoseAg = $this->agRepository->update($agRequestDTO->toArray(), $id);
            if (is_null($udoseAg->getOriginal('device_id')) && $udoseAg->device_id) {
                $this->updateAssociatedDeviceAsInstalled($udoseAg, StockTypes::INSTALLED);
            }
            if ($udoseAg->device_id && ($udoseAg->device_id !== $udoseAg->getOriginal('device_id'))) {
                $this->updateAssociatedDeviceAsInstalled($udoseAg, StockTypes::INSTALLED);
                $this->updateDetachedDeviceAsFactoryIncoming($udoseAg->getOriginal('device_id'));
            }
            if (is_null($udoseAg->device_id) && ! is_null($udoseAg->getOriginal('device_id'))) {
                $this->updateDetachedDeviceAsFactoryIncoming($udoseAg->getOriginal('device_id'));
            }

            return $udoseAg;
        });

        return $this->toJsonResource($udoseAg);
    }

    private function updateDetachedDeviceAsFactoryIncoming($deviceId): void
    {
        $device = $this->deviceRepository->getById($deviceId);
        $stockType = $this->stockTypeRepository->getByName(StockTypes::FACTORY_INCOMING);
        $device->update(['stock_type_id' => $stockType->id]);
    }

    public function getDetail(int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->agRepository->getById($id));
    }

    public function delete($id): void
    {
        $this->agRepository->delete($id);
    }
}
