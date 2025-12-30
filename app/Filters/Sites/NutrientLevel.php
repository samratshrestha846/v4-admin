<?php

namespace App\Filters\Sites;

use App\Filters\BaseFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * @NutrientLevel
 */
class NutrientLevel extends BaseFilter
{
    public const FILTER_KEY = 'nutrientLevel';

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
                if ($availableFilter === 'less-than-twenty') {
                    $query->orWhereHas('latestFourHour', function ($query) {
                        $query->where('tank_level_percent', '<', 20);
                    });
                }
                if ($availableFilter === 'less-than-fifty') {
                    $query->orWhereHas('latestFourHour', function ($query) {
                        $query->where('tank_level_percent', '<=', 50)
                            ->where('tank_level_percent', '>', 20);
                    });
                }
                if ($availableFilter === 'grt-than-fifty') {
                    $query->orWhereHas('latestFourHour', function ($query) {
                        $query->where('tank_level_percent', '>', 50);
                    });
                }
            }
        });
    }
}
