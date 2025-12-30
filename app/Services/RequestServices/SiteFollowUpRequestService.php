<?php

namespace App\Services\RequestServices;

use App\Http\Requests\SiteFollowUp\SiteFollowUpRequestDTO;
use App\Http\Resources\SiteFollowUp\SiteFollowUpResource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Site\Repositories\SiteFollowUp\SiteFollowUpRepositoryInterface;

class SiteFollowUpRequestService extends BaseRequestService
{
    public function __construct(protected SiteFollowUpRepositoryInterface $siteFollowUpRepository)
    {
        $this->jsonResource = new SiteFollowUpResource([]);
    }

    public function create(SiteFollowUpRequestDTO $requestDTO): Model|JsonResource
    {
        return $this->toJsonResource($this->siteFollowUpRepository->create($requestDTO->toArray()));
    }

    public function update(SiteFollowUpRequestDTO $requestDTO, int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->siteFollowUpRepository->update($requestDTO->toArray(), $id));
    }
}
