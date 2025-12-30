<?php

namespace App\Services\RequestServices\Supplement;

use App\Http\Requests\Supplement\SupplementNutrientRequestDTO;
use App\Http\Resources\Supplement\SupplementNutrientResource;
use App\Repositories\Supplement\SupplementNutrientRepositoryInterface;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;

class SupplementNutrientRequestService extends BaseRequestService
{
    public function __construct(private SupplementNutrientRepositoryInterface $supplementNutrientRepository)
    {
        $this->jsonResource = new SupplementNutrientResource([]);
    }

    public function list(): AnonymousResourceCollection
    {
        return $this->jsonResource->collection($this->supplementNutrientRepository->getAll());
    }

    public function nonMethaneReducerList(): AnonymousResourceCollection
    {
        return $this->jsonResource->collection($this->supplementNutrientRepository->getAllNonMethaneReducer());
    }

    public function methaneReducerList(): AnonymousResourceCollection
    {
        return $this->jsonResource->collection($this->supplementNutrientRepository->getAllMethaneReducer());
    }

    public function create(SupplementNutrientRequestDTO $requestDTO): Model|JsonResource
    {
        return $this->toJsonResource($this->supplementNutrientRepository->create($requestDTO->toArray()));
    }

    public function getById(int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->supplementNutrientRepository->getById($id));
    }

    public function update(SupplementNutrientRequestDTO $requestDTO, int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->supplementNutrientRepository->update($requestDTO->toArray(), $id));
    }

    public function delete(int $id): void
    {
        $this->supplementNutrientRepository->delete($id);
    }
}
