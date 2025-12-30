<?php

namespace App\Services\RequestServices;

use App\Http\Resources\MapLayer\MapLayerResource;
use App\Repositories\MapLayer\MapLayerRepositoryInterface;

class MapLayerRequestService extends BaseRequestService
{
    public function __construct(protected MapLayerRepositoryInterface $mapLayerRepository)
    {
        $this->jsonResource = new MapLayerResource([]);
    }

    public function getList(): \Illuminate\Database\Eloquent\Collection|array|\Illuminate\Support\Collection
    {
        return $this->collectionToResource(
            $this->mapLayerRepository->getAll()
        );
    }

    public function getMapLayersByCustomerId(int $customerId)
    {
        return $this->collectionToResource(
            $this->mapLayerRepository->getAllByCustomerId($customerId)
        );
    }

    public function getCoordinatesByCustomerIdAndMapLayerId(int $customerId, int $mapLayerId): array
    {
        return $this->mapLayerRepository->getCoordinateByCustomerIdAndMapLayerId($customerId, $mapLayerId);
    }
}
