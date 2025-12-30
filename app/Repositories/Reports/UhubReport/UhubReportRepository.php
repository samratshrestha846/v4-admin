<?php

namespace App\Repositories\Reports\UhubReport;

use App\Repositories\BaseDBRepository;
use App\Repositories\CriteriaInterface;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Modules\Site\Models\UdoseRecordTwentyFourHour;

/**
 * @UhubReportRepository
 */
class UhubReportRepository extends BaseDBRepository implements UhubReportInterface
{
    protected array $filterable;

    protected array $requestColumns;

    protected array $defaultColumns = [
        'sites.name as site_name',
        'sites.site_number as site_number',
        'udose_record_twenty_four_hours.message_date as message_date',
        'water_flow',
        'nutrient_flow',
        'target_dose',
        'trigger_point',
    ];

    protected array $availableFilterables = [
        'site_id' => ['column' => 'sites.id', 'operator' => 'wherein'],
        'customer_id' => ['column' => 'customers.id', 'operator' => 'where'],
        'property_id' => ['column' => 'customer_properties.id', 'operator' => 'where'],
        'supplement_id' => ['column' => 'supplements.id', 'operator' => 'where'],
        'credit_type' => ['column' => 'sites.credit_type', 'operator' => 'where'],
        'dosing_mode' => ['column' => 'udose_record_settings.dosing_mode', 'operator' => 'where'],
        'start_date' => [
            'column' => 'udose_record_twenty_four_hours.message_date',
            'operator' => 'where',
            'against' => '>=',
        ],
        'end_date' => [
            'column' => 'udose_record_twenty_four_hours.message_date',
            'operator' => 'where',
            'against' => '<=',
        ],
    ];

    public function getDataForReportQuery(array $filterable, array $requestColumns): Builder
    {
        $this->filterable = $filterable;
        $this->requestColumns = $requestColumns;
        $columns = $this->defaultColumns;

        $query = DB::table('udose_record_twenty_four_hours');
        $query = $this->joinTables($query, $filterable);
        $query = $this->applyFilters($query, $filterable);
        $columns = $this->selectColumns($columns);

        $query = $query->where('sites.status', '!=', '2')
            ->where('sites.installation_type', 'udose')
            ->orderBy('udose_record_twenty_four_hours.id');

        return $query->select($columns);
    }

    public function joinTables($query, $filterable): Builder
    {
        $query = $query
            ->join('sites', 'udose_record_twenty_four_hours.site_id', '=', 'sites.id')
            ->join('udose_record_settings', 'udose_record_twenty_four_hours.udose_record_setting_id', '=',
                'udose_record_settings.id');

        if (
            isset($filterable['customer_id']) ||
            isset($filterable['property_id']) ||
            in_array('customer', $this->requestColumns, true) ||
            in_array('property', $this->requestColumns, true)
        ) {
            $query->join('customer_properties', 'sites.customer_property_id', '=', 'customer_properties.id')
                ->join('customers', 'customer_properties.customer_id', '=', 'customers.id');
        }

        if (isset($filterable['supplement_id']) || in_array('supplement_name', $this->requestColumns, true)) {
            $query->join('supplements', 'udose_record_settings.supplement_id', '=', 'supplements.id');
        }

        return $query;
    }

    public function applyFilters(Builder $query, array $filterable): Builder
    {
        $filtersToApply = array_intersect(array_keys($this->availableFilterables), array_keys($filterable));

        foreach ($filtersToApply as $filterKey) {
            $filter = $this->availableFilterables[$filterKey];
            if ($filter['operator'] === 'wherein') {
                $filterArr = explode(',', $filterable[$filterKey]);
                $query->whereIn($filter['column'], $filterArr);
            } else {
                $query->{$filter['operator']}($filter['column'], $filter['against'] ?? '=', $filterable[$filterKey]);
            }
        }

        return $query;
    }

    public function selectColumns(array $columns): array
    {
        foreach ($this->requestColumns as $requestColumn) {
            $col = match ($requestColumn) {
                'supplement_name' => 'supplements.name as supplement_name',
                'customer' => 'customers.business_name as customer',
                'property' => 'customer_properties.name as property',
                'rainfall' => 'udose_record_twenty_four_hours.rainfall as rainfall',
                default => null,
            };
            $columns[] = $col;
        }

        return $columns;
    }

    public function exportReport(?Closure $closure = null, CriteriaInterface ...$criterias): \Illuminate\Database\Eloquent\Builder
    {
        $query = $this->model()->newQuery()
            ->with('site.siteSupplement')
            ->with('siteSupplement');

        if ($closure instanceof Closure) {
            $closure($query);
        }

        foreach ($criterias as $criteria) {
            $criteria->apply($query);
        }

        return $query;
    }

    protected function model(): Model
    {
        return new UdoseRecordTwentyFourHour;
    }
}
