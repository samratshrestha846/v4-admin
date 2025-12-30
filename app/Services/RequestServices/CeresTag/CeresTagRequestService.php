<?php

namespace App\Services\RequestServices\CeresTag;

use App\Http\Resources\CeresTag\CeresTagResource;
use App\Models\CeresTag\CeresTagDetail;
use App\Repositories\CeresTag\CeresTagRepositoryInterface;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @CeresTagRequestService
 */
class CeresTagRequestService extends BaseRequestService
{
    public function __construct(protected CeresTagRepositoryInterface $ceresTagRepository)
    {
        $this->jsonResource = new CeresTagResource([]);
    }

    public function getList($pageSize, $customerPropertyId = null, ?string $search = null): LengthAwarePaginator
    {
        return $this->paginationToResource(
            $this->getListByCustomerPropertyId($pageSize, $customerPropertyId, $search)
        );
    }

    public function getListByCustomerPropertyId(int $pageSize, ?int $customerPropertyId = null, ?string $search = null): LengthAwarePaginator
    {
        return $this->paginationToResource(
            $this->ceresTagRepository->getPaginated($pageSize,
                function (Builder $builder) use ($customerPropertyId, $search) {
                    if ($customerPropertyId) {
                        $builder->where('customer_property_id', $customerPropertyId);
                    }
                    if ($search) {
                        $builder->orWhere(function (Builder $builder) use ($search) {
                            if ($search) {
                                $builder->orWhere('esn', 'like', sprintf('%%%s%%', $search));
                                $builder->orWhere('vid', 'like', sprintf('%%%s%%', $search));
                            }
                        });
                    }
                    $builder->with('customerProperty');
                })
        );
    }

    public function getDetailById(int $id): Model|JsonResource
    {
        $ceresTag = $this->ceresTagRepository->getById($id);
        $ceresTag->load('customerProperty', 'animalUpdates');

        return $this->toJsonResource($ceresTag);
    }

    public function getDetailByEsn(string $esn): Model
    {
        return $this->ceresTagRepository->getFirstByKey(CeresTagDetail::ESN, $esn);
    }

    public function updateAnimalLastUpdatedAt(string $lastAnimalTakenOffAt, string $animalLastUpdatedAt, int $ceresTagId): Model|JsonResource
    {
        /** @var CeresTagDetail $ceresTag */
        $ceresTag = $this->ceresTagRepository->getById($ceresTagId);
        $ceresTag->{CeresTagDetail::LAST_ANIMAL_UPDATED_AT} = $animalLastUpdatedAt;
        $ceresTag->{CeresTagDetail::LAST_ANIMAL_TAKEN_OFF_AT} = $lastAnimalTakenOffAt;
        $ceresTag->save();

        $ceresTag->animalUpdates()->create([
            'animal_tag_taken_off_at' => $lastAnimalTakenOffAt,
            'animal_tag_put_on_at' => $animalLastUpdatedAt,
        ]);

        return $this->toJsonResource($ceresTag);
    }
}
