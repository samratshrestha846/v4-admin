<?php

namespace App\Services\RequestServices\Horticulture;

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
use Modules\Horticulture\Http\Requests\Block\BlockRequestDTO;
use Modules\Horticulture\Http\Requests\Cropable\CropableRequestDTO;
use Modules\Horticulture\Http\Requests\SubBlock\SubBlockRequestDTO;
use Modules\Horticulture\Http\Resources\BlockCropResource;
use Modules\Horticulture\Http\Resources\BlockResource;
use Modules\Horticulture\Http\Resources\SubBlockResource;
use Modules\Horticulture\Models\Block;
use Modules\Horticulture\Models\Concerns\ColumnConstants\BlockColumnConstant;
use Modules\Horticulture\Repositories\Block\BlockRepositoryInterface;

class BlockRequestService extends BaseRequestService
{
    public function __construct(private BlockRepositoryInterface $blockRepository)
    {
        $this->jsonResource = new BlockResource([]);
    }

    public function getListByPaddockId(int $paddockId): \Illuminate\Database\Eloquent\Collection|array|Collection
    {
        return $this->collectionToResource(
            $this->blockRepository->getAll(
                function (Builder $query) use ($paddockId) {
                    $query->where(BlockColumnConstant::PADDOCK_ID, $paddockId)
                        ->withCount(['subBlocks'])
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
        return $this->toJsonResource($this->blockRepository->getById($id));
    }

    public function createSubBlock(SubBlockRequestDTO $blockRequestDTO, $blockId): SubBlockResource
    {
        /** @var Block $block */
        $block = $this->blockRepository->getById($blockId);

        return SubBlockResource::make($block->subBlocks()->create($blockRequestDTO->toArray()));
    }

    public function update(BlockRequestDTO $blockRequestDTO, int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->blockRepository->update($blockRequestDTO->toArray(), $id));
    }

    public function delete($id): void
    {
        $this->blockRepository->delete($id);
    }

    public function createCrop(CropableRequestDTO $blockRequestDTO, int $blockId): BlockCropResource
    {
        /** @var Block $block */
        $block = $this->blockRepository->getById($blockId);
        $cropable = $block->crops()->create($blockRequestDTO->toArray());

        return BlockCropResource::make($cropable);
    }

    public function getSubBlockCropList($blockId, $pageSize = Constants::DEFAULT_PAGE_SIZE): AnonymousResourceCollection
    {
        /** @var Block $block */
        $block = $this->blockRepository->getById($blockId);
        $block->load(['crops.crop' => function (BelongsTo $builder) {
            $builder->orderByDesc('id');
        }, 'crops.cropable']);

        return BlockCropResource::collection($block->crops);
    }
}
