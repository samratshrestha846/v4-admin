<?php

namespace App\Repositories\MapLayer;

use App\Repositories\BaseDBRepositoryInterface;
use App\Repositories\CriteriaInterface;
use Closure;
use Illuminate\Database\Eloquent\Collection;

interface MapLayerRepositoryInterface extends BaseDBRepositoryInterface
{
    public function getAllByCustomerId(
        int $customerId,
        ?Closure $closure = null,
        CriteriaInterface ...$criterias
    ): Collection;

    public function getCoordinateByCustomerIdAndMapLayerId(int $customerId, int $mapLayerId): array|Collection;
}
