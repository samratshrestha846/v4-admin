<?php

namespace App\Services\RequestServices\Horticulture;

use App\Services\RequestServices\BaseRequestService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Request;
use Modules\Horticulture\Http\Requests\Block\BlockRequestDTO;
use Modules\Horticulture\Http\Requests\Paddock\PaddockCreateRequestDTO;
use Modules\Horticulture\Http\Requests\Paddock\PaddockListRequestDTO;
use Modules\Horticulture\Http\Resources\BlockResource;
use Modules\Horticulture\Http\Resources\PaddockResource;
use Modules\Horticulture\Models\Concerns\Criterias\PaddockListCriteria;
use Modules\Horticulture\Models\Paddock;
use Modules\Horticulture\Repositories\Paddock\PaddockRepositoryInterface;

class PaddockRequestService extends BaseRequestService
{
    public function __construct(protected PaddockRepositoryInterface $paddockRepositoryInterface)
    {
        $this->jsonResource = new PaddockResource([]);
    }

    public function getList(PaddockListRequestDTO $paddockListRequestDTO): LengthAwarePaginator
    {
        return $this->paginationToResource(
            $this->paddockRepositoryInterface->getPaginated(
                $paddockListRequestDTO->pageSize,
                function (Builder $builder) {
                    $builder->with(['customerProperty.customer'])
                        ->withCount('blocks')
                        ->orderBy('id', 'desc');
                },
                new PaddockListCriteria($paddockListRequestDTO)),
        );
    }

    public function delete(Request $request, int $id): void
    {
        $this->paddockRepositoryInterface->delete($id);
    }

    public function createBlock(BlockRequestDTO $blockRequestDTO, $paddockId): BlockResource
    {
        /** @var Paddock $paddock */
        $paddock = $this->paddockRepositoryInterface->getById($paddockId);

        return BlockResource::make($paddock->blocks()->create($blockRequestDTO->toArray()));
    }

    public function create(PaddockCreateRequestDTO $paddockCreateRequestDTO): Model|JsonResource
    {
        return $this->toJsonResource(
            model: $this->paddockRepositoryInterface->create($paddockCreateRequestDTO->toArray())
        );
    }

    public function getDetail(Request $request, int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->paddockRepositoryInterface->getFirstByKey(
            key: 'id',
            value: $id,
            closure: function (Builder $builder) {
                $builder->with(['customerProperty.customer'])
                    ->withCount('blocks');
            })
        );
    }

    public function update(PaddockCreateRequestDTO $paddockCreateRequestDTO, int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->paddockRepositoryInterface->update($paddockCreateRequestDTO->toArray(), $id));
    }
}
