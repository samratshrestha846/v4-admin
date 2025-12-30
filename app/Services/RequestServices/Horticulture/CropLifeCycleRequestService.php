<?php

namespace App\Services\RequestServices\Horticulture;

use App\Services\RequestServices\BaseRequestService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Horticulture\Http\Requests\Cropable\CropLifeCycleListDTO;
use Modules\Horticulture\Http\Requests\CropLifeCycle\CropLifeCycleRequestDTO;
use Modules\Horticulture\Http\Resources\CropLifeCycleResource;
use Modules\Horticulture\Models\Concerns\Criterias\CropLifeCycleCriteria;
use Modules\Horticulture\Repositories\CropLifeCycle\CropLifeCycleRepositoryInterface;

class CropLifeCycleRequestService extends BaseRequestService
{
    public function __construct(protected CropLifeCycleRepositoryInterface $cropLifeCycleRepository)
    {
        $this->jsonResource = new CropLifeCycleResource([]);
    }

    public function getList(CropLifeCycleListDTO $requestDTO): LengthAwarePaginator
    {
        return $this->paginationToResource($this->cropLifeCycleRepository->getPaginated(
            pageSize: $requestDTO->pageSize,
            closure: function ($builder) {
                $builder->with('crop');
            },
            criterias: new CropLifeCycleCriteria($requestDTO)
        ));
    }

    public function getDetail(Request $request, int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->cropLifeCycleRepository->getById($id));
    }

    public function store(CropLifeCycleRequestDTO $requestDTO): Model|JsonResource
    {
        return $this->toJsonResource($this->cropLifeCycleRepository->create($requestDTO->toArray()));
    }

    public function update(CropLifeCycleRequestDTO $requestDTO, int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->cropLifeCycleRepository->update($requestDTO->toArray(), $id));
    }

    public function destroy(int $id): void
    {
        $this->cropLifeCycleRepository->delete($id);
    }
}
