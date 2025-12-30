<?php

declare(strict_types=1);

namespace Modules\Setting\Services;

use App\Services\RequestServices\BaseRequestService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Modules\Setting\Http\Requests\AlarmType\AlarmTypeListDTO;
use Modules\Setting\Http\Requests\AlarmType\AlarmTypeRequestDTO;
use Modules\Setting\Http\Resources\AlarmType\AlarmTypeResource;
use Modules\Setting\Http\Resources\AlarmType\AlarmTypeShortResource;
use Modules\Setting\Models\AlarmType;
use Modules\Setting\Repositories\AlarmTypeRepositoryInterface;

class AlarmTypeRequestService extends BaseRequestService
{
    public function __construct(
        public readonly AlarmTypeRepositoryInterface $repository
    ) {
        $this->jsonResource = new AlarmTypeResource([]);
    }

    public function getList(AlarmTypeListDTO $listDto): LengthAwarePaginator
    {
        return $this->paginationToResource($this->repository->getPaginated($listDto->pageSize, function (Builder $builder) use ($listDto) {
            /** @var AlarmType $builder */
            $builder->severityLevel($listDto->severityLevel)
                ->status($listDto->status)
                ->visibleToCustomer($listDto->visibleToCustomer);
        }));
    }

    public function getDropdown(AlarmTypeListDTO $listDto): \Illuminate\Database\Eloquent\Collection|array|Collection
    {
        return $this->collectionToResource($this->repository->getAll(), new AlarmTypeShortResource([]));
    }

    public function getById(mixed $id): JsonResource|Model
    {
        return $this->toJsonResource($this->repository->getById($id));
    }

    public function create(AlarmTypeRequestDTO $requestDto): JsonResource|Model
    {
        return $this->jsonResource->make($this->repository->create($requestDto->toArray()));
    }

    public function update(AlarmTypeRequestDTO $requestDto, int $id): JsonResource|Model
    {
        return $this->jsonResource->make($this->repository->update($requestDto->toArray(), $id));
    }
}
