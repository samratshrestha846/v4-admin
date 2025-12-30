<?php

declare(strict_types=1);

namespace Modules\CarbonCredit\Repositories\CarbonCredit;

use App\Constants\DBTables;
use App\Repositories\BaseDBRepository;
use Closure;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Modules\CarbonCredit\Models\CarbonCredit;
use Modules\CarbonCredit\Models\Concerns\ColumnConstants\CarbonCreditColumnConstant;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerPropertyColumnConstant;

class CarbonCreditRepository extends BaseDBRepository implements CarbonCreditRepositoryInterface
{
    protected CarbonCredit $model;

    public function getAggregatedValuesBySite($pageSize, ?Closure $closure = null): LengthAwarePaginator
    {
        $modelQuery = $this->getCarbonCreditBySiteQuery()->with('site.customerProperty.customer');
        if ($closure) {
            $closure($modelQuery);
        }

        return $modelQuery->paginate($pageSize);
    }

    private function getCarbonCreditBySiteQuery($loadSites = true): Builder
    {
        return $this->model()->newModelQuery()
            ->select(
                CarbonCreditColumnConstant::SITE_ID,
                DB::raw(sprintf('sum(%s) as total_actual_emission', CarbonCreditColumnConstant::ACTUAL_EMISSION)),
                DB::raw(sprintf("sum(JSON_EXTRACT(%s, '$.total_nutrient_flow')) as supplement_feed_in_ml", CarbonCreditColumnConstant::EF_CALC)),
                DB::raw(sprintf("sum(JSON_EXTRACT(%s, '$.result')) as total_project_emission", CarbonCreditColumnConstant::PROJECT_EMISSIONS)),
                DB::raw(sprintf("sum(JSON_EXTRACT(%s, '$.result')) as total_baseline_emission", CarbonCreditColumnConstant::BASELINE_EM_CALC)),
            )
            ->groupBy(CarbonCreditColumnConstant::SITE_ID)
            ->orderBy('total_actual_emission', 'desc');
    }

    public function model(): CarbonCredit
    {
        return new CarbonCredit;
    }

    public function getAllQuery(?Closure $closure = null): Builder
    {
        $query = $this->model()->newQuery();
        if (! is_null($closure)) {
            $closure($query);
        }

        return $query;
    }

    public function getAggregatedValuesByCustomerProperty($pageSize, ?Closure $closure = null): LengthAwarePaginator
    {
        $modelQuery = $this->getCarbonCreditByCustomerPropertyQuery();
        if ($closure) {
            $closure($modelQuery);
        }

        return $modelQuery->paginate($pageSize);
    }

    public function getCarbonCreditByCustomerPropertyQuery(): Builder
    {
        $query = $this->model()->newModelQuery()
            ->join(DBTables::SITES, DBTables::SITES.'.id', '=', DBTables::CARBON_CREDITS.'.site_id')
            ->select(
                'customer_property_id',
                DB::raw(sprintf('sum(%s) as total_actual_emission', CarbonCreditColumnConstant::ACTUAL_EMISSION)),
                DB::raw(sprintf("sum(JSON_EXTRACT(%s, '$.total_nutrient_flow')) as supplement_feed_in_ml", CarbonCreditColumnConstant::EF_CALC)),
                DB::raw(sprintf("sum(JSON_EXTRACT(%s, '$.result')) as total_project_emission", CarbonCreditColumnConstant::PROJECT_EMISSIONS)),
                DB::raw(sprintf("sum(JSON_EXTRACT(%s, '$.result')) as total_baseline_emission", CarbonCreditColumnConstant::BASELINE_EM_CALC)),
            )
            ->groupBy('customer_property_id')
            ->orderBy('total_actual_emission', 'desc');

        return $query;
    }

    public function getAggregatedValuesByCustomer($pageSize, ?Closure $closure = null): LengthAwarePaginator
    {
        $modelQuery = $this->getCarbonCreditByCustomerQuery();
        if ($closure) {
            $closure($modelQuery);
        }

        return $modelQuery->paginate($pageSize);
    }

    public function getCarbonCreditByCustomerQuery(): Builder
    {
        $query = $this->model()->newModelQuery()
            ->join(DBTables::SITES, DBTables::SITES.'.id', '=', DBTables::CARBON_CREDITS.'.site_id')
            ->join(DBTables::CUSTOMER_PROPERTIES, DBTables::CUSTOMER_PROPERTIES.'.id', '=', DBTables::SITES.'.customer_property_id')
            ->select(
                'customer_id',
                DB::raw(sprintf('sum(%s) as total_actual_emission', CarbonCreditColumnConstant::ACTUAL_EMISSION)),
                DB::raw(sprintf("sum(JSON_EXTRACT(%s, '$.total_nutrient_flow')) as supplement_feed_in_ml", CarbonCreditColumnConstant::EF_CALC)),
                DB::raw(sprintf("sum(JSON_EXTRACT(%s, '$.result')) as total_project_emission", CarbonCreditColumnConstant::PROJECT_EMISSIONS)),
                DB::raw(sprintf("sum(JSON_EXTRACT(%s, '$.result')) as total_baseline_emission", CarbonCreditColumnConstant::BASELINE_EM_CALC)),
            )
            ->groupBy('customer_id')
            ->orderBy('total_actual_emission', 'desc');

        return $query;
    }

    public function getAggregatedValuesBySiteIds(array $siteIds, ?Closure $closure = null): Collection
    {
        return $this->getCarbonCreditBySiteQuery()
            ->whereIn(CarbonCreditColumnConstant::SITE_ID, $siteIds)
            ->get();

    }

    public function getAggregatedValuesByCustomerIds(array $customerIds, ?Closure $closure = null): Collection
    {
        return $this->getCarbonCreditByCustomerQuery()
            ->whereIn(CustomerPropertyColumnConstant::CUSTOMER_ID, $customerIds)
            ->get();

    }

    public function getAggregatedValuesByCustomerPropertyIds(array $customerPropertyIds, ?Closure $closure = null): Collection
    {
        return $this->getCarbonCreditByCustomerPropertyQuery()
            ->whereIn('customer_property_id', $customerPropertyIds)
            ->get();

    }

    public function getTotalEmissions(string $column, ?Closure $closure = null): float
    {
        $query = $this->model()->newQuery();

        if ($closure instanceof Closure) {
            $closure($query);
        }

        return (float) $query->sum($column);
    }

    public function getAggregatedValues(?Closure $closure): Collection
    {
        $query = $this->model()->newQuery()
            ->select(DB::raw(sprintf('sum(%s) as total_actual_emission', CarbonCreditColumnConstant::ACTUAL_EMISSION)),
                DB::raw(sprintf("sum(JSON_EXTRACT(%s, '$.total_nutrient_flow')) as supplement_feed_in_ml", CarbonCreditColumnConstant::EF_CALC)),
                DB::raw(sprintf("sum(JSON_EXTRACT(%s, '$.result')) as total_project_emission", CarbonCreditColumnConstant::PROJECT_EMISSIONS)),
                DB::raw(sprintf("sum(JSON_EXTRACT(%s, '$.result')) as total_baseline_emission", CarbonCreditColumnConstant::BASELINE_EM_CALC)), );
        if ($closure instanceof Closure) {
            $closure($query);
        }

        return $query->get();
    }

    public function getCarbonCreditHolderCount(?Closure $closure = null): Collection
    {
        $query = $this->model()->newQuery()
            ->select('site_id')
            ->distinct('site_id');
        if ($closure instanceof Closure) {
            $closure($query);
        }

        return $query->get();
    }
}
