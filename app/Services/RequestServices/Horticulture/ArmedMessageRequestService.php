<?php

namespace App\Services\RequestServices\Horticulture;

use App\Http\Requests\Horticulture\ArmedMessageListRequestDTO;
use App\Http\Resources\HortiCulture\ArmedMessageResource;
use App\Repositories\Horticulture\ArmedMessage\ArmedMessageRepository;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Horticulture\Models\Concerns\Criterias\ArmedMessageListCriteria;

/**
 * @ArmedMessageRequestService
 */
class ArmedMessageRequestService extends BaseRequestService
{
    public function __construct(protected ArmedMessageRepository $repository)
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
