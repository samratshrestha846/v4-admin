<?php

namespace App\Services\RequestServices\CeresTag;

use App\Criterias\CeresTagObservationListCriteria;
use App\Http\Requests\CeresTag\CeresTagObservationRequestDTO;
use App\Http\Requests\CeresTag\PFIDailySummary\CeresTagPFIDailySummaryRequestDTO;
use App\Http\Resources\CeresTag\CeresTagPFIDailySummaryResource;
use App\Models\CeresTag\CeresTagDetail;
use App\Models\CeresTag\CeresTagPFIDailySummary;
use App\Repositories\CeresTag\CeresTagPFIDailySummaryRepositoryInterface;
use App\Repositories\CeresTag\CeresTagRepositoryInterface;
use App\Services\RequestServices\BaseRequestService;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;

/**
 * @CeresTagPFIDailySummaryRequestService
 */
class CeresTagPFIDailySummaryRequestService extends BaseRequestService
{
    public function __construct(
        private CeresTagPFIDailySummaryRepositoryInterface $ceresTagPFIDailySummaryRepository,
        private CeresTagRepositoryInterface $ceresTagRepository
    ) {
        $this->jsonResource = new CeresTagPFIDailySummaryResource([]);
    }

    public function getListByCustomerPropertyId(
        CeresTagObservationRequestDTO $requestDTO,
        $customerPropertyId
    ): \Illuminate\Database\Eloquent\Collection|array {
        $requestDTO->customerPropertyId = $customerPropertyId;

        $data = [];
        $resultSet = $this->ceresTagPFIDailySummaryRepository->getSummaryGroupByDate(
            function (Builder $builder) use ($requestDTO) {
                if ($requestDTO->asOfDateFrom) {
                    $builder->where('observation_date', '>=', $requestDTO->asOfDateFrom);
                }

                if ($requestDTO->asOfDateTo) {
                    $builder->where(
                        'observation_date',
                        '<=',
                        Carbon::create($requestDTO->asOfDateTo)->addDay(1)->format('Y-m-d')
                    );
                }

                if ($requestDTO->customerPropertyId) {
                    $builder->where('customer_property_id', $requestDTO->customerPropertyId);
                }
                $builder->orderBy('observation_date');
            }
        );
        $resultSet->each(function ($resultItem) use (&$data) {
            $data[] = [
                'observation_date' => $resultItem->observation_date,
                'data' => [
                    $resultItem->index_0,
                    $resultItem->index_1,
                    $resultItem->index_2,
                    $resultItem->index_3,
                    $resultItem->index_4,
                    $resultItem->index_5,
                    $resultItem->index_6,
                    $resultItem->index_7,
                    $resultItem->index_8,
                ],
            ];
        });

        return $data;
    }

    public function create(CeresTagPFIDailySummaryRequestDTO $requestDTO): Model|JsonResource
    {
        $data = $requestDTO->toArray();
        $data += [
            'customer_property_id' => CeresTagDetail::query()->where('esn', $requestDTO->esn)->first(
            )->customer_property_id,
        ];
        /** @var CeresTagPFIDailySummary $ceresTagPFIDailySummary */
        $ceresTagPFIDailySummary = $this->ceresTagPFIDailySummaryRepository->create($data);

        return $this->toJsonResource($ceresTagPFIDailySummary);
    }

    public function getListByCeresTagId(CeresTagObservationRequestDTO $requestDTO, $ceresTagId): LengthAwarePaginator
    {
        $requestDTO->ceresTagId = $ceresTagId;

        return $this->paginationToResource(
            $this->ceresTagPFIDailySummaryRepository->getPaginated(
                $requestDTO->pageSize,
                null,
                new CeresTagObservationListCriteria($requestDTO)
            )
        );
    }

    public function getHistogramByCeresTagId(
        CeresTagObservationRequestDTO $requestDTO,
        $ceresTagId
    ): \Illuminate\Database\Eloquent\Collection|array|Collection {
        $requestDTO->ceresTagId = $ceresTagId;
        $ceresTag = $this->ceresTagRepository->getById($ceresTagId);

        return $this->ceresTagPFIDailySummaryRepository->getAll(
            function (Builder $builder) use ($ceresTag) {
                if ($ceresTag->last_animal_updated_at) {
                    $builder->where('observation_date', '>=', $ceresTag->last_animal_updated_at);
                }
            },
            new CeresTagObservationListCriteria($requestDTO)
        );
    }
}
