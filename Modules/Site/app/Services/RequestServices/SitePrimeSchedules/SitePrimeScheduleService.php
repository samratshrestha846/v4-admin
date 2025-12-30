<?php

declare(strict_types=1);

namespace Modules\Site\Services\RequestServices\SitePrimeSchedules;

use App\Exceptions\CustomException;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Modules\Site\Http\Requests\SitePrimeSchedules\SitePrimeScheduleListRequestDTO;
use Modules\Site\Http\Requests\SitePrimeSchedules\SitePrimeScheduleUpdateRequestDTO;
use Modules\Site\Http\Responses\SitePrimeSchedules\SitePrimeScheduleResource;
use Modules\Site\Models\Criterias\SitePrimeScheduleListCriteria;
use Modules\Site\Repositories\SitePrimeSchedules\SitePrimeScheduleRepositoryInterface;

class SitePrimeScheduleService extends BaseRequestService
{
    public function __construct(
        protected SitePrimeScheduleRepositoryInterface $sitePrimeScheduleRepository
    ) {
        $this->jsonResource = new SitePrimeScheduleResource([]);
    }

    public function list(SitePrimeScheduleListRequestDTO $requestListDTO): LengthAwarePaginator
    {
        return $this->paginationToResource(
            $this->sitePrimeScheduleRepository->getPaginated(
                $requestListDTO->pageSize,
                criterias: new SitePrimeScheduleListCriteria($requestListDTO)
            )
        );
    }

    /**
     * @throws CustomException
     */
    public function sync(SitePrimeScheduleUpdateRequestDTO $requestDTO, int $siteId): Collection
    {
        return $this->dbTransaction(function () use ($requestDTO, $siteId) {
            /** @var Collection $sitePrimeSchedules */
            $sitePrimeSchedules = $this->sitePrimeScheduleRepository->syncSchedules($requestDTO, $siteId);

            return $this->collectionToResource($sitePrimeSchedules);
        });
    }

    /**
     * @throws CustomException
     */
    public function deleteBySiteId(int $siteId): void
    {
        $this->dbTransaction(function () use ($siteId) {
            $this->sitePrimeScheduleRepository->deleteBySiteId($siteId);
        });
    }
}
