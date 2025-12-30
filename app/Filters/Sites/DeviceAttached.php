<?php

namespace App\Filters\Sites;

use App\Filters\BaseFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * @DeviceAttached
 */
class DeviceAttached extends BaseFilter
{
    public const FILTER_KEY = 'device';

    public function __construct()
    {
        parent::__construct(self::FILTER_KEY);
    }

    public function applyFilter(Builder $query, Request $request): Builder
    {
        $filters = $request->get($this->getBaseFilterKey());
        if (empty($filters[$this->filterKey])) {
            return $query;
        }

        $availableFilters = explode(',', $filters[$this->filterKey]);

        return $query->where(function ($query) use ($availableFilters) {
            foreach ($availableFilters as $availableFilter) {
                if ($availableFilter === 'device-not-attached') {
                    $query->whereNull('device_id');
                }
            }
        });
    }
}
