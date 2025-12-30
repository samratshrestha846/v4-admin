<?php

namespace App\Services\RequestServices\Lab;

use App\Http\Resources\Lab\LabSampleTypeResource;
use App\Http\Resources\Lab\LabSampleTypeShortResource;
use App\Repositories\LabSampleType\LabSampleTypeInterface;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Resources\Json\JsonResource;

class LabSampleTypeRequestService extends BaseRequestService
{
    public function __construct(protected LabSampleTypeInterface $labTestTypeInterface)
    {
        $this->jsonResource = new LabSampleTypeResource([]);
    }

    public function getDropdown(Request $request): AnonymousResourceCollection
    {
        return LabSampleTypeShortResource::collection(
            $this->labTestTypeInterface->getAll(
                function ($builder) {
                    $builder->select('id', 'name');
                }
            )
        );
    }

    public function getDetail(Request $request, int $id): JsonResource|Model
    {
        return $this->toJsonResource($this->labTestTypeInterface->getById($id));
    }
}
