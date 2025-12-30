<?php

declare(strict_types=1);

namespace Modules\Device\Services;

use App\Services\RequestServices\BaseRequestService;
use Illuminate\Database\Eloquent\Model;
use Modules\Device\Http\Requests\Device\DeviceStockRequestDTO;
use Modules\Device\Http\Resources\Device\DeviceStockResource;
use Modules\Device\Repositories\DeviceStock\DeviceStockRepository;

class DeviceStockRequestService extends BaseRequestService
{
    public function __construct(protected DeviceStockRepository $deviceStockRepository)
    {
        $this->jsonResource = new DeviceStockResource([]);
    }

    public function createDeviceStock(DeviceStockRequestDTO $deviceStockRequestDTO): Model
    {
        return $this->deviceStockRepository->create($deviceStockRequestDTO->toArray());
    }

    public function update(DeviceStockRequestDTO $deviceStockRequestDTO, int $id): Model
    {
        return $this->deviceStockRepository->update($deviceStockRequestDTO->toArray(), $id);
    }
}
