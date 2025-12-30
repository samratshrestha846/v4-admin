<?php

namespace App\Services\RequestServices\Horticulture;

use App\Services\RequestServices\BaseRequestService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;
use Modules\Horticulture\Http\Requests\Fertilizer\FertilizerListRequestDTO;
use Modules\Horticulture\Http\Requests\Fertilizer\FertilizerRequestDTO;
use Modules\Horticulture\Http\Resources\FertilizerResource;
use Modules\Horticulture\Models\Concerns\Criterias\FertilizerListCriteria;
use Modules\Horticulture\Repositories\Fertilizer\FertilizerRepositoryInterface;

class FertilizerRequestService extends BaseRequestService
{
    public function __construct(protected FertilizerRepositoryInterface $fertilizerRepository)
    {
        $this->jsonResource = new FertilizerResource([]);
    }

    public function getList(FertilizerListRequestDTO $listRequestDTO): \Illuminate\Database\Eloquent\Collection|array|Collection
    {
        return $this->collectionToResource(
            $this->fertilizerRepository->getAll(null, new FertilizerListCriteria($listRequestDTO))
        );
    }

    public function create(FertilizerRequestDTO $fertilizerRequestDTO): Model|JsonResource
    {
        return $this->toJsonResource($this->fertilizerRepository->create($fertilizerRequestDTO->toArray()));
    }

    public function getDetail(int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->fertilizerRepository->getById($id));
    }

    public function update(FertilizerRequestDTO $fertilizerRequestDTO, int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->fertilizerRepository->update($fertilizerRequestDTO->toArray(), $id));
    }
}
