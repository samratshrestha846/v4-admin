<?php

namespace App\Services\RequestServices\Horticulture;

use App\Services\RequestServices\BaseRequestService;
use Illuminate\Database\Eloquent\Builder;
use Modules\Horticulture\Http\Requests\UdoseAgDailyMessage\UdoseAgDailyMessageListRequestDTO;
use Modules\Horticulture\Http\Resources\UdoseAgDailyMessageResource;
use Modules\Horticulture\Models\Concerns\Criterias\UdoseAgDailyMessageListCriteria;
use Modules\Horticulture\Repositories\DailyMessage\UdoseAgDailyMessageRepositoryInterface;

/**
 * @UdoseAgDailyMessageRequestService
 */
class UdoseAgDailyMessageRequestService extends BaseRequestService
{
    public function __construct(protected UdoseAgDailyMessageRepositoryInterface $repository)
    {
        $this->jsonResource = new UdoseAgDailyMessageResource([]);
    }

    public function getAllDailyMessages(UdoseAgDailyMessageListRequestDTO $requestDTO, int $udoseAgId)
    {
        return $this->paginationToResource($this->repository->getPaginated(
            $requestDTO->pageSize,
            function (Builder $builder) use ($udoseAgId) {
                $builder->where('udose_ag_id', $udoseAgId)->orderByDesc('message_date');
            },
            new UdoseAgDailyMessageListCriteria($requestDTO)
        ));
    }
}
