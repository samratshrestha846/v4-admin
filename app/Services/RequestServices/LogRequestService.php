<?php

namespace App\Services\RequestServices;

use App\Criterias\LogCriteria;
use App\Http\Requests\Log\LogCreateRequestDTO;
use App\Http\Requests\Log\LogRequestDTO;
use App\Http\Resources\Log\LogResource;
use App\Repositories\Log\LogRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;

class LogRequestService extends BaseRequestService
{
    public function __construct(protected LogRepositoryInterface $logRepositoryInterface)
    {
        $this->jsonResource = new LogResource([]);
    }

    public function getList(LogRequestDTO $requestDto): LengthAwarePaginator
    {
        return $this->paginationToResource(
            $this->logRepositoryInterface->getPaginated(
                $requestDto->pageSize,
                function (Builder $builder) {
                    $builder->with(['user', 'model'])
                        ->orderByDesc('id');
                },
                new LogCriteria($requestDto)
            ));
    }

    public function create(LogCreateRequestDTO $requestDTO): Model|JsonResource
    {
        return $this->toJsonResource($this->logRepositoryInterface->create($requestDTO->toArray()));
    }
}
