<?php

namespace App\Services\RequestServices\CeresTag;

use App\Criterias\CeresTagObservationListCriteria;
use App\Http\Requests\CeresTag\CeresTagObservationRequestDTO;
use App\Http\Resources\CeresTag\CeresTagObservationResource;
use App\Models\CeresTag\CeresTagDetail;
use App\Repositories\CeresTag\CeresTagObservationRepositoryInterface;
use App\Repositories\CeresTag\CeresTagRepositoryInterface;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @CeresTagRequestService
 */
class CeresTagObservationRequestService extends BaseRequestService
{
    public function __construct(protected CeresTagObservationRepositoryInterface $ceresTagObservationRepository, protected CeresTagRepositoryInterface $ceresTagRepository)
    {
        $this->jsonResource = new CeresTagObservationResource([]);
    }

    public function getObservationByCeresTagId(CeresTagObservationRequestDTO $ceresTagObservationRequestDTO, int $ceresTagId)
    {
        /** @var CeresTagDetail $ceresTag */
        $ceresTag = $this->ceresTagRepository->getById($ceresTagId);
        $esn = $ceresTag->esn;

        return $this->ceresTagObservationRepository->getPaginated($ceresTagObservationRequestDTO->pageSize, function (Builder $builder) use ($esn, $ceresTag) {
            $builder->where('esn', $esn)
                ->orderBy('id', 'DESC');
            if ($ceresTag->last_animal_updated_at) {
                $builder->where('observation_date', '>=', $ceresTag->last_animal_updated_at);
            }
        }, new CeresTagObservationListCriteria($ceresTagObservationRequestDTO));
    }

    public function getObservationHistoryByCeresTagId(CeresTagObservationRequestDTO $ceresTagObservationRequestDTO, int $ceresTagId): \Illuminate\Pagination\LengthAwarePaginator
    {
        /** @var CeresTagDetail $ceresTag */
        $ceresTag = $this->ceresTagRepository->getById($ceresTagId);
        $esn = $ceresTag->esn;

        return $this->ceresTagObservationRepository->getPaginated($ceresTagObservationRequestDTO->pageSize, function (Builder $builder) use ($esn) {
            $builder->where('esn', $esn)
                ->orderBy('id', 'DESC');
        }, new CeresTagObservationListCriteria($ceresTagObservationRequestDTO));
    }

    public function getAll(CeresTagObservationRequestDTO $ceresTagObservationRequestDTO): AnonymousResourceCollection
    {
        $data = $this->ceresTagObservationRepository
            ->getAll(function (Builder $builder) {
                $builder->with('customerProperty', 'ceresTag');
            }, new CeresTagObservationListCriteria($ceresTagObservationRequestDTO));

        return CeresTagObservationResource::collection($data);
    }

    public function export(CeresTagObservationRequestDTO $ceresTagObservationRequestDTO, int $ceresTagId): array
    {
        /** @var CeresTagDetail $ceresTag */
        $ceresTag = $this->ceresTagRepository->getById($ceresTagId);
        $esn = $ceresTag->esn;

        $observations = $this->ceresTagObservationRepository->getAll(function (Builder $builder) use ($esn) {
            $builder->where('esn', $esn)
                ->orderBy('id', 'DESC');
        }, new CeresTagObservationListCriteria($ceresTagObservationRequestDTO));

        return [
            'observations' => $observations,
            'ceresTag' => $ceresTag,
        ];
    }
}
