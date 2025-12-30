<?php

namespace App\Repositories\Optiweigh;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;

interface OptiweighInterface
{
    public function getWeightChartKpis(Request $request, $customerPropertyId): Collection;

    public function getWeightDistributionKpis(Request $request, int $customerPropertyId): Collection;
}
