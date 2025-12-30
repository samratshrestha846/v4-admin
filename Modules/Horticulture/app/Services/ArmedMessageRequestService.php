<?php

namespace Modules\Horticulture\Services;

use App\Services\RequestServices\BaseRequestService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Horticulture\Http\Requests\ArmedMessage\ArmedMessageListRequestDTO;
use Modules\Horticulture\Http\Resources\ArmedMessageResource;
use Modules\Horticulture\Models\Concerns\Criterias\ArmedMessageListCriteria;
use Modules\Horticulture\Repositories\ArmedMessage\ArmedMessageRepositoryInterface;

/**
 * @ArmedMessageRequestService
 */
class ArmedMessageRequestService extends BaseRequestService
{
    public function __construct(protected readonly ArmedMessageRepositoryInterface $repository)
    {
        $this->jsonResource = new ArmedMessageResource([]);
    }

    public function getAllArmedMessages(ArmedMessageListRequestDTO $requestDTO, int $udoseAgId): LengthAwarePaginator
    {
        return $this->paginationToResource($this->repository->getPaginated(
            $requestDTO->pageSize,
            function (Builder $builder) use ($udoseAgId) {
                $builder->where('udose_ag_id', $udoseAgId)->with(['udoseAg']);
            },
            new ArmedMessageListCriteria($requestDTO)
        ));
    }

    public function getArmedMessage(int $udoseAgId, int $sessionId): JsonResource
    {
        return $this->toJsonResource($this->repository->getArmMessageFirstBySessionAndUdoseAgId($udoseAgId, $sessionId));
    }
}
