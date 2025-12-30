<?php

declare(strict_types=1);

namespace Modules\CarbonCredit\Repositories\CarbonCredit;

use App\Repositories\BaseDBRepositoryInterface;
use Closure;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

interface CarbonCreditRepositoryInterface extends BaseDBRepositoryInterface
{
    public function getAggregatedValuesBySite($pageSize, ?Closure $closure = null): LengthAwarePaginator;

    public function getAggregatedValuesBySiteIds(array $siteIds, ?Closure $closure = null): Collection;

    public function getAggregatedValuesByCustomerProperty($pageSize, ?Closure $closure = null): LengthAwarePaginator;

    public function getAggregatedValuesByCustomerPropertyIds(array $siteIds, ?Closure $closure = null): Collection;

    public function getAggregatedValuesByCustomer($pageSize, ?Closure $closure = null): LengthAwarePaginator;

    public function getAggregatedValuesByCustomerIds(array $siteIds, ?Closure $closure = null): Collection;

    public function getAllQuery(): Builder;

    public function getTotalEmissions(string $column, ?Closure $closure = null): float;

    public function getAggregatedValues(?Closure $closure): Collection;

    public function getCarbonCreditHolderCount(?Closure $closure = null): Collection;
}
