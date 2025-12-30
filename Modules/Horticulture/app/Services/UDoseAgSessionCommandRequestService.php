<?php

namespace Modules\Horticulture\Services;

use App\Services\RequestServices\BaseRequestService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Horticulture\Http\Requests\UDoseAgSessionCommand\UDoseAgSessionCommandRequestDTO;
use Modules\Horticulture\Http\Resources\UdoseAgSessionSummaryResource;
use Modules\Horticulture\Repositories\UDoseAgSessionCommand\UDoseAgSessionCommandRepositoryInterface;

/**
 * @UdoseAgSessionSummaryRequestService
 */
class UDoseAgSessionCommandRequestService extends BaseRequestService
{
    public function __construct(protected UDoseAgSessionCommandRepositoryInterface $repository)
    {
        $this->jsonResource = new UdoseAgSessionSummaryResource([]);
    }

    public function create(UDoseAgSessionCommandRequestDTO $requestDTO): Model|JsonResource
    {
        return $this->toJsonResource($this->repository->create($requestDTO->toArray()));
    }

    public function listByUDoseAg(int $pageSize, int $udoseAgId)
    {
        return $this->paginationToResource($this->repository->getPaginated($udoseAgId, function ($builder) use ($udoseAgId) {
            $builder->where('udose_ag_id', $udoseAgId)
                ->with('udoseAg');
        }));
    }

    public function getById(int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->repository->getById($id));
    }
}
