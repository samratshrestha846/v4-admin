<?php

namespace App\Services\RequestServices;

use App\Http\Resources\Optiweigh\OptiweighKpisResource;
use App\Repositories\Optiweigh\OptiweighInterface;
use Illuminate\Database\Eloquent\Collection as DatabaseCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class OptiweighKpiRequestService extends BaseRequestService
{
    public function __construct(protected OptiweighInterface $optiweighInterface)
    {
        $this->jsonResource = new OptiweighKpisResource([]);
    }

    public function getWeightChartKpis(Request $request, $customerPropertyId): DatabaseCollection|array|Collection
    {
        return $this->collectionToResource($this->optiweighInterface->getWeightChartKpis($request, $customerPropertyId));
    }
}
