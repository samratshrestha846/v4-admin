<?php

namespace App\Services\RequestServices\Livestock;

use App\Http\Requests\Livestock\LivestockRequestDTO;
use App\Http\Resources\LIvestock\LivestockResource;
use App\Repositories\Livestock\LivestockRepositoryInterface;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;

class LivestockRequestService extends BaseRequestService
{
    public function __construct(
        protected LivestockRepositoryInterface $livestockRepository,
    ) {
        $this->jsonResource = new LivestockResource([]);
    }

    public function getAllLivestock(): \Illuminate\Database\Eloquent\Collection|array|Collection
    {
        return $this->collectionToResource($this->livestockRepository->getAll());
    }

    public function getLivestockDetail(int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->livestockRepository->getById($id));
    }

    public function create(LivestockRequestDTO $livestockRequestDTO): Model|JsonResource
    {
        return $this->toJsonResource($this->livestockRepository->create($livestockRequestDTO->toArray()));
    }

    public function update(LivestockRequestDTO $livestockRequestDTO, int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->livestockRepository->update($livestockRequestDTO->toArray(), $id));
    }

    public function delete(int $id): void
    {
        $this->livestockRepository->delete($id);
    }
}
