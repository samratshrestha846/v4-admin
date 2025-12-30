<?php

namespace Modules\Horticulture\Services;

use App\Constants\Constants;
use App\Services\RequestServices\BaseRequestService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;
use Modules\Horticulture\Http\Requests\Cropable\CropableRequestDTO;
use Modules\Horticulture\Http\Requests\SubBlock\SubBlockRequestDTO;
use Modules\Horticulture\Http\Resources\BlockCropResource;
use Modules\Horticulture\Http\Resources\SubBlockResource;
use Modules\Horticulture\Models\Concerns\ColumnConstants\SubBlockColumnConstant;
use Modules\Horticulture\Models\SubBlock;
use Modules\Horticulture\Repositories\SubBlock\SubBlockRepositoryInterface;

class SubBlockRequestService extends BaseRequestService
{
    public function __construct(private readonly SubBlockRepositoryInterface $subBlockRepository)
    {
        $this->jsonResource = new SubBlockResource([]);
    }

    public function getListByBlockId(int $blockId): \Illuminate\Database\Eloquent\Collection|array|Collection
    {
        return $this->collectionToResource(
            $this->subBlockRepository->getAll(
                function (Builder $query) use ($blockId) {
                    $query->where(SubBlockColumnConstant::BLOCK_ID, $blockId)
                        ->with(['crops.crop.lifeCycle', 'crops' => function (MorphMany $query) {
                            $query->where('date_from', '<=', Carbon::now()->format('Y-m-d'))
                                ->where('date_to', '>=', Carbon::now()->format('Y-m-d'))
                                ->latest();
                        }]);
                }
            )
        );
    }

    public function getDetail(int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->subBlockRepository->getById($id));
    }

    public function update(SubBlockRequestDTO $blockRequestDTO, int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->subBlockRepository->update($blockRequestDTO->toArray(), $id));
    }

    public function delete($id): void
    {
        $this->subBlockRepository->delete($id);
    }

    public function createCrop(CropableRequestDTO $blockRequestDTO, int $subBlockId): BlockCropResource
    {
        /** @var SubBlock $subBlock */
        $subBlock = $this->subBlockRepository->getById($subBlockId);
        $cropable = $subBlock->crops()->create($blockRequestDTO->toArray());

        return BlockCropResource::make($cropable);
    }

    public function getSubBlockCropList($subBlockId, $pageSize = Constants::DEFAULT_PAGE_SIZE): AnonymousResourceCollection
    {
        /** @var SubBlock $subBlock */
        $subBlock = $this->subBlockRepository->getById($subBlockId);
        $subBlock->load(['crops.crop' => function (BelongsTo $builder) {
            $builder->orderByDesc('id');
        }, 'crops.cropable']);

        return BlockCropResource::collection($subBlock->crops);
    }
}
