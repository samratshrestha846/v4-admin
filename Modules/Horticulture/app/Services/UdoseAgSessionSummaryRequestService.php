<?php

namespace Modules\Horticulture\Services;

use App\Services\RequestServices\BaseRequestService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Horticulture\Http\Requests\UdoseAgSessionSummary\UdoseAgSessionSummaryListRequestDTO;
use Modules\Horticulture\Http\Resources\UdoseAgSessionSummaryResource;
use Modules\Horticulture\Models\Concerns\Criterias\UdoseAgSessionSummaryListCriteria;
use Modules\Horticulture\Repositories\UdoseAgSessionSummary\UdoseAgSessionSummaryRepository;

/**
 * @UdoseAgSessionSummaryRequestService
 */
class UdoseAgSessionSummaryRequestService extends BaseRequestService
{
    public function __construct(protected UdoseAgSessionSummaryRepository $repository)
    {
        $this->jsonResource = new UdoseAgSessionSummaryResource([]);
    }

    public function getAllUdoseAgSessionSummary(
        UdoseAgSessionSummaryListRequestDTO $requestDto,
        int $udoseAgId
    ): LengthAwarePaginator {
        return $this->paginationToResource(
            $this->repository->getPaginated(
                $requestDto->pageSize,
                function ($builder) use ($udoseAgId) {
                    $builder->where('udose_ag_id', $udoseAgId)->with(
                        'fertilizer',
                        'paddock',
                        'block',
                        'subBlock',
                        'customerProperty',
                    );
                },
                new UdoseAgSessionSummaryListCriteria($requestDto)
            )
        );
    }

    public function detail(int $sessionSummaryId): JsonResource
    {
        $sessionSummary = $this->repository->getById($sessionSummaryId);
        $sessionSummary->load(
            'fertilizer',
            'paddock',
            'block',
            'subBlock',
            'customerProperty',
            'armedMessages',
            'sessionStart',
            'sessionEnd',
            'runningVolumes'
        );

        return $this->toJsonResource($sessionSummary);
    }

    public function update(int $id, UDoseAgSessionSummaryUpdateRequestDTO $requestDTO): Model|JsonResource
    {
        return $this->toJsonResource($this->repository->update($requestDTO->toArray(), $id));
    }
}
