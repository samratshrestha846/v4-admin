<?php

namespace App\Services\RequestServices;

use App\Criterias\SaleListCriteria;
use App\Exceptions\CustomException;
use App\Http\Requests\Sale\SaleListRequestDTO;
use App\Http\Requests\Sale\SaleRequestDTO;
use App\Http\Resources\Sale\SaleResource;
use App\Repositories\Sale\SaleRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;

class SaleRequestService extends BaseRequestService
{
    public function __construct(protected SaleRepositoryInterface $saleInterface)
    {
        $this->jsonResource = new SaleResource([]);
    }

    /**
     * @throws CustomException
     */
    public function create(SaleRequestDTO $requestDTO): Model
    {
        return $this->saleInterface->create(data: $requestDTO->toArray());
    }

    public function getById(int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->saleInterface->getById($id));
    }

    /**
     * @throws CustomException
     */
    public function update(SaleRequestDTO $requestDTO, int $id): Model
    {
        return $this->saleInterface->update(data: $requestDTO->toArray(), id: $id);
    }

    public function getList(SaleListRequestDTO $saleListRequestDTO): LengthAwarePaginator
    {
        return $this->paginationToResource(
            paginatedList: $this->saleInterface->getPaginated(
                pageSize: $saleListRequestDTO->pageSize,
                closure: function (Builder $builder) {
                    $builder->with(['customer', 'referrer']);
                },
                criterias: new SaleListCriteria($saleListRequestDTO)
            )
        );
    }
}
