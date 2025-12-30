<?php

namespace Modules\Note\Services;

use App\Services\RequestServices\BaseRequestService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Note\Http\Requests\NoteListRequestDTO;
use Modules\Note\Http\Resources\DeviceMaintenanceResource;
use Modules\Note\Models\Concerns\Criterias\NoteCriteria;
use Modules\Note\Repositories\DeviceMaintenanceRepositoryInterface;

class DeviceMaintenanceRequestService extends BaseRequestService
{
    public function __construct(
        private readonly DeviceMaintenanceRepositoryInterface $deviceMaintenanceRepository
    ) {
        $this->jsonResource = new DeviceMaintenanceResource([]);
    }

    public function getPaginatedList(NoteListRequestDTO $listRequestDTO): LengthAwarePaginator
    {
        return $this->paginationToResource($this->deviceMaintenanceRepository->getPaginated($listRequestDTO->pageSize, function ($query) {
            $query->orderBy('created_at', 'desc')
                ->with('createdBy');
        }, new NoteCriteria(
            $listRequestDTO)));
    }

    public function getDetail($id): Model|JsonResource
    {
        return $this->toJsonResource($this->deviceMaintenanceRepository->getById($id));
    }
}
