<?php

namespace App\Services\RequestServices\Horticulture;

use App\Services\RequestServices\BaseRequestService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Horticulture\Http\Requests\Cropable\CropableRequestDTO;
use Modules\Horticulture\Http\Resources\BlockCropResource;
use Modules\Horticulture\Repositories\BlockCrop\BlockCropRepositoryInterface;

class BlockCropRequestService extends BaseRequestService
{
    public function __construct(protected BlockCropRepositoryInterface $blockCropRepository)
    {
        $this->jsonResource = new BlockCropResource([]);
    }

    public function getDetail(int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->blockCropRepository->getById($id));
    }

    public function update(CropableRequestDTO $requestDTO, int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->blockCropRepository->update($requestDTO->toArray(), $id));
    }

    public function delete(int $cropableId): void
    {
        $this->blockCropRepository->delete($cropableId);
    }
}
