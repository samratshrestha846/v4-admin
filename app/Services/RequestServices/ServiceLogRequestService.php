<?php

namespace App\Services\RequestServices;

use App\Http\Requests\ServiceLog\ServiceLogRequestDTO;
use App\Http\Resources\ServiceLog\ServiceLogResource;
use App\Models\Concerns\ColumnConstants\SiteFollowUpColumnConstant;
use App\Repositories\ServiceLog\ServiceLogRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Site\Models\SiteFollowUp;
use Modules\Site\Repositories\SiteFollowUp\SiteFollowUpRepositoryInterface;

class ServiceLogRequestService extends BaseRequestService
{
    public function __construct(
        protected ServiceLogRepositoryInterface $serviceLogRepositoryInterface,
        protected SiteFollowUpRepositoryInterface $siteFollowUpRepositoryInterface
    ) {
        $this->jsonResource = new ServiceLogResource([]);
    }

    public function create(ServiceLogRequestDTO $requestDTO): Model|JsonResource
    {
        if ($requestDTO->followUpId) {
            $this->siteFollowUpRepositoryInterface->update([
                SiteFollowUpColumnConstant::STATUS => SiteFollowUp::STATUS_COMPLETED,
            ], $requestDTO->followUpId);
        }

        return $this->toJsonResource($this->serviceLogRepositoryInterface->create($requestDTO->toArray()));
    }

    public function update(ServiceLogRequestDTO $requestDTO, int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->serviceLogRepositoryInterface->update($requestDTO->toArray(), $id));
    }
}
