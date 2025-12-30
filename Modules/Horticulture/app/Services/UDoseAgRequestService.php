<?php

namespace Modules\Horticulture\Services;

use App\Constants\Constants;
use App\Constants\Status;
use App\Exceptions\CustomException;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Modules\Horticulture\Events\UdoseAgCreated;
use Modules\Horticulture\Events\UdoseAgUpdated;
use Modules\Horticulture\Http\Requests\UdoseAg\UDoseAgListRequestDTO;
use Modules\Horticulture\Http\Requests\UdoseAg\UDoseAgRequestDTO;
use Modules\Horticulture\Http\Resources\UDoseAgResource;
use Modules\Horticulture\Http\Resources\UDoseAgSiteActivityResource;
use Modules\Horticulture\Models\Concerns\Criterias\UDoseAgListCriteria;
use Modules\Horticulture\Models\UDoseAg;
use Modules\Horticulture\Repositories\UDoseAgRepositoryInterface;
use Modules\Horticulture\Repositories\UDoseAgSiteActivity\UDoseAgSiteActivityRepositoryInterface;

class UDoseAgRequestService extends BaseRequestService
{
    public function __construct(
        private readonly UDoseAgRepositoryInterface $agRepository,
        private readonly UDoseAgSiteActivityRepositoryInterface $siteActivityRepository,
    ) {
        $this->jsonResource = new UDoseAgResource([]);
    }

    public function getList(UDoseAgListRequestDTO $agListRequestDTO): LengthAwarePaginator
    {
        return $this->paginationToResource(
            $this->agRepository->getPaginated(
                $agListRequestDTO->pageSize,
                function (Builder $builder) {
                    $builder->where('status', '<>', Status::TEST_SITE)
                        ->with('device', 'customer');
                },
                new UDoseAgListCriteria($agListRequestDTO)
            )
        );
    }

    public function getDetail(int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->agRepository->getById($id));
    }

    public function delete($id): void
    {
        $this->agRepository->delete($id);
    }

    public function getLatestActivities(): AnonymousResourceCollection
    {
        return UDoseAgSiteActivityResource::collection(
            $this->siteActivityRepository->getAll(function (Builder $builder) {
                $builder->orderBy('id', 'desc')
                    ->with('udoseAg', 'user')
                    ->limit(3);
            })
        );
    }

    public function getSiteActivities(int $pageSize = Constants::DEFAULT_PAGE_SIZE): LengthAwarePaginator
    {
        $paginatedData = $this->siteActivityRepository->getPaginated(
            $pageSize ?: Constants::DEFAULT_PAGE_SIZE,
            function (Builder $builder) {
                $builder->with('udoseAg', 'user');
            }
        );

        $collection = $this->collectionToResource($paginatedData->items(), UDoseAgSiteActivityResource::make([]));
        $paginatedData->setCollection($collection);

        return $paginatedData;
    }

    public function getUDoseAgSiteActivityList(int $udoseAgId): Collection
    {
        $paginationItems = $this->siteActivityRepository->getPaginated(
            pageSize: Constants::DEFAULT_PAGE_SIZE,
            closure: function ($builder) use ($udoseAgId) {
                $builder->where('udose_ag_id', $udoseAgId)
                    ->with('udoseAg', 'user');
            }
        );

        return $this->paginationItemsToResource($paginationItems->items(), UDoseAgSiteActivityResource::make([]));

    }

    /**
     * @throws CustomException
     */
    public function create(UDoseAgRequestDTO $requestDTO): Model|JsonResource
    {
        return $this->toJsonResource(
            $this->dbTransaction(function () use ($requestDTO) {
                /** @var UDoseAg $udoseAg */
                $udoseAg = $this->agRepository->create($requestDTO->toArray());
                event(new UDoseAgCreated($udoseAg, Auth::user()));

                return $udoseAg;
            }));
    }

    /**
     * @throws CustomException
     */
    public function update(UDoseAgRequestDTO $agRequestDTO, int $id): Model|JsonResource
    {
        return $this->toJsonResource(
            $this->dbTransaction(function () use ($agRequestDTO, $id) {
                /** @var UDoseAg $oldUdoseAg */
                $oldUdoseAg = $this->agRepository->getById($id);
                /** @var UDoseAg $udoseAg */
                $udoseAg = $this->agRepository->update($agRequestDTO->toArray(), $id);

                event(new UDoseAgUpdated($udoseAg, $oldUdoseAg, Auth::user()));

                return $udoseAg;
            }));
    }
}
