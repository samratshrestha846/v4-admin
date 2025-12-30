<?php

namespace App\Services\RequestServices;

use App\Http\Resources\Optiweigh\CustomerOptiweighRecordResource;
use App\Repositories\Optiweigh\OptiweighInterface;
use Illuminate\Database\Eloquent\Collection as DatabaseCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class CustomerOptiweighRequestService extends BaseRequestService
{
    public function __construct(protected OptiweighInterface $optiweighInterface)
    {
        $this->jsonResource = new CustomerOptiweighRecordResource([]);
    }

    public function getWeightDistributionKpis(Request $request, int $customerPropertyId): DatabaseCollection|array|Collection
    {
        return $this->optiweighInterface->getWeightDistributionKpis($request, $customerPropertyId);
    }
}
