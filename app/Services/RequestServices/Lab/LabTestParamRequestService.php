<?php

namespace App\Services\RequestServices\Lab;

use App\Criterias\LabTestParamListCriteria;
use App\Http\Requests\LabTest\LabTestParamListRequestDTO;
use App\Http\Resources\Lab\LabTestParamResource;
use App\Repositories\LabTestParam\LabTestParamInterface;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection as DataCollection;

class LabTestParamRequestService extends BaseRequestService
{
    public function __construct(protected LabTestParamInterface $labTestParamInterface)
    {
        $this->jsonResource = new LabTestParamResource([]);
    }

    public function getAll(LabTestParamListRequestDTO $labTestParamListRequestDTO): Collection|DataCollection|array
    {
        return $this->collectionToResource($this->labTestParamInterface->getAll(
            function ($builder) {
                $builder->select(['id', 'lab_sample_type_id', 'test_type', 'params']);
            },
            new LabTestParamListCriteria($labTestParamListRequestDTO)
        ));
    }

    public function getDetail(int $id): Model|JsonResource
    {
        return $this->toJsonResource($this->labTestParamInterface->getById($id));
    }
}
