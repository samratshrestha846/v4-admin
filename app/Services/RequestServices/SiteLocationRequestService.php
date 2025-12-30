<?php

namespace App\Services\RequestServices;

use App\Constants\Constants;
use App\Criterias\Device\SiteLocationListCriteria;
use App\Http\Requests\Device\SiteLocationListRequestDTO;
use App\Models\Concerns\ColumnConstants\SiteLocationColumnConstant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\Site\Http\Responses\SiteLocation\SiteLocationResource;
use Modules\Site\Repositories\Site\SiteLocation\SiteLocationRepositoryInterface;

class SiteLocationRequestService extends BaseRequestService
{
    public function __construct(
        protected SiteLocationRepositoryInterface $siteLocationRepository,
    ) {
        $this->jsonResource = new SiteLocationResource([]);
    }

    public function getList(SiteLocationListRequestDTO $listRequestDTO): LengthAwarePaginator
    {
        return $this->paginationToResource($this->siteLocationRepository->getPaginated($listRequestDTO->pageSize,
            function ($query) {
                $query->whereNotNull(SiteLocationColumnConstant::ACTION)
                    ->with('site.customerProperty.customer', 'device')
                    ->orderBy(SiteLocationColumnConstant::ID, 'desc');
            }, new SiteLocationListCriteria($listRequestDTO)));
    }

    public function getDeviceHistoryListById(int $id): LengthAwarePaginator
    {
        return $this->paginationToResource(
            $this->siteLocationRepository->getPaginated(
                Constants::DEFAULT_PAGE_SIZE,
                function (Builder $query) use ($id) {
                    $query->where(SiteLocationColumnConstant::DEVICE_ID, $id)
                        ->with('site.customerProperty.customer', 'device')
                        ->orderByDesc('updated_at');
                }
            )
        );
    }
}
