<?php

namespace App\Services\RequestServices\Supplement;

use App\Constants\Constants;
use App\Http\Requests\Supplement\SupplementRequestDTO;
use App\Http\Resources\Supplement\SupplementResource;
use App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant;
use App\Models\Supplement;
use App\Repositories\Supplement\SupplementRepositoryInterface;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;

class SupplementRequestService extends BaseRequestService
{
    public function __construct(private readonly SupplementRepositoryInterface $supplementRepository)
    {
        $this->jsonResource = new SupplementResource([]);
    }

    public function getList(Request $request): LengthAwarePaginator
    {
        return $this->paginationToResource(
            $this->supplementRepository->getPaginated(
                pageSize: $request->input('per_page', Constants::DEFAULT_PAGE_SIZE),
                closure: function ($builder) use ($request) {
                    $builder->where(SupplementColumnConstant::IS_ACTIVE, (bool) $request->input(SupplementColumnConstant::IS_ACTIVE, true));
                    if ($request->input('search')) {
                        $builder->where(SupplementColumnConstant::NAME, 'like', '%'.$request->input('search').'%');
                    }
                }
            )
        );
    }

    public function list(Request $request): AnonymousResourceCollection
    {
        return $this->jsonResource->collection($this->supplementRepository->getAll(
            closure: function ($builder) use ($request) {
                $builder->where(SupplementColumnConstant::IS_ACTIVE, (bool) $request->input(SupplementColumnConstant::IS_ACTIVE, true));
            }
        ));
    }

    public function create(SupplementRequestDTO $requestDTO): Model|JsonResource
    {
        return $this->toJsonResource($this->supplementRepository->create($requestDTO->toArray()));
    }

    public function getById(int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->supplementRepository->getById($id));
    }

    public function update(SupplementRequestDTO $requestDTO, int $id): Model|JsonResource
    {
        /** @var Supplement $supplement */
        $supplement = $this->supplementRepository->update($requestDTO->toArray(), $id);

        return $this->toJsonResource(
            $this->supplementRepository->getLatestByExternalDeviceId($supplement->external_device_id)
        );
    }

    public function getSupplementsForScreenApp(Request $request): Collection
    {
        return $this->supplementRepository->getAll(
            closure: function ($builder) {
                $builder->select(
                    [
                        SupplementColumnConstant::ID,
                        SupplementColumnConstant::EXTERNAL_DEVICE_ID,
                        SupplementColumnConstant::NAME,
                        SupplementColumnConstant::DENSITY,
                    ])->active(true);
            }
        );
    }

    public function getDropdown(Request $request): Collection
    {
        return $this->supplementRepository->getAll(
            closure: function ($builder) {
                $builder->select(
                    [
                        SupplementColumnConstant::ID,
                        SupplementColumnConstant::EXTERNAL_DEVICE_ID,
                        SupplementColumnConstant::NAME,
                        SupplementColumnConstant::NUTRITION,
                    ])->active(true);
            }
        );
    }
}
