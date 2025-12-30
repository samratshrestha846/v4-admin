<?php

namespace Modules\Horticulture\Services;

use App\Constants\Constants;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Horticulture\Http\Requests\CropLifeCycle\CropLifeCycleRequestDTO;
use Modules\Horticulture\Http\Resources\CropLifeCycleResource;
use Modules\Horticulture\Repositories\CropLifeCycle\CropLifeCycleRepositoryInterface;

class CropLifeCycleRequestService extends BaseRequestService
{
    public function __construct(protected readonly CropLifeCycleRepositoryInterface $cropLifeCycleRepository)
    {
        $this->jsonResource = new CropLifeCycleResource([]);
    }

    public function getList(Request $request): LengthAwarePaginator
    {
        return $this->paginationToResource($this->cropLifeCycleRepository->getPaginated(
            (int) $request->input('page_size', Constants::DEFAULT_PAGE_SIZE)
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
