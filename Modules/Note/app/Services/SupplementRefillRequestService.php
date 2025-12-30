<?php

namespace Modules\Note\Services;

use App\Services\RequestServices\BaseRequestService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Note\Http\Requests\NoteListRequestDTO;
use Modules\Note\Http\Resources\SupplementRefillResource;
use Modules\Note\Models\Concerns\Criterias\NoteCriteria;
use Modules\Note\Repositories\SupplementRefillRepositoryInterface;

class SupplementRefillRequestService extends BaseRequestService
{
    public function __construct(
        private readonly SupplementRefillRepositoryInterface $supplementRefillRepository
    ) {
        $this->jsonResource = new SupplementRefillResource([]);
    }

    public function getPaginatedList(NoteListRequestDTO $listRequestDTO): LengthAwarePaginator
    {
        return $this->paginationToResource($this->supplementRefillRepository->getPaginated($listRequestDTO->pageSize, function ($query) {
            $query->orderBy('created_at', 'desc')
                ->with('createdBy');
        }, new NoteCriteria(
            $listRequestDTO)));
    }

    public function getDetail($id): Model|JsonResource
    {
        return $this->toJsonResource($this->supplementRefillRepository->getById($id));
    }
}
