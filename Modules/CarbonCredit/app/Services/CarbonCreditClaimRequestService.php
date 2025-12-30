<?php

declare(strict_types=1);

namespace Modules\CarbonCredit\Services;

use App\Services\RequestServices\BaseRequestService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\CarbonCredit\Http\Requests\CarbonCreditClaim\CarbonCreditClaimListDTO;
use Modules\CarbonCredit\Http\Requests\CarbonCreditClaim\CarbonCreditClaimRequestDTO;
use Modules\CarbonCredit\Http\Resources\CarbonCreditClaim\CarbonCreditClaimResource;
use Modules\CarbonCredit\Repositories\CarbonCreditClaimRepositoryInterface;

class CarbonCreditClaimRequestService extends BaseRequestService
{
    public function __construct(
        public readonly CarbonCreditClaimRepositoryInterface $repository
    ) {
        $this->jsonResource = new CarbonCreditClaimResource([]);
    }

    public function getList(CarbonCreditClaimListDTO $listDto): LengthAwarePaginator
    {
        return $this->paginationToResource($this->repository->getPaginated($listDto->pageSize));
    }

    public function getById(mixed $id): JsonResource|Model
    {
        return $this->toJsonResource($this->repository->getById($id));
    }

    public function create(CarbonCreditClaimRequestDTO $requestDto): JsonResource|Model
    {
        return $this->jsonResource->make($this->repository->create($requestDto->toArray()));
    }

    public function update(CarbonCreditClaimRequestDTO $requestDto, int $id): JsonResource|Model
    {
        return $this->jsonResource->make($this->repository->update($requestDto->toArray(), $id));
    }

    public function delete(int $id): void
    {
        $this->repository->delete($id);
    }
}
