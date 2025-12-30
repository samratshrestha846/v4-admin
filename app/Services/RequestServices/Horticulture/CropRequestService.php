<?php

namespace App\Services\RequestServices\Horticulture;

use App\Constants\Constants;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Horticulture\Http\Requests\Crop\CropRequestDTO;
use Modules\Horticulture\Http\Resources\CropResource;
use Modules\Horticulture\Repositories\Crop\CropRepositoryInterface;

class CropRequestService extends BaseRequestService
{
    public function __construct(protected CropRepositoryInterface $cropRepositoryInterface)
    {
        $this->jsonResource = new CropResource([]);
    }

    public function getList(Request $request): LengthAwarePaginator
    {
        return $this->paginationToResource(
            $this->cropRepositoryInterface->getPaginated(
                (int) $request->input('page_size', Constants::DEFAULT_PAGE_SIZE)
            )
        );
    }

    public function store(CropRequestDTO $cropRequestDTO): Model|JsonResource
    {
        return $this->toJsonResource($this->cropRepositoryInterface->create($cropRequestDTO->toArray()));
    }

    public function getDetail(Request $request, int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->cropRepositoryInterface->getById($id));
    }

    public function update(CropRequestDTO $cropRequestDTO, int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->cropRepositoryInterface->update($cropRequestDTO->toArray(), $id));
    }
}
