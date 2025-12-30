<?php

namespace App\Filters\Sites;

use App\Filters\BaseFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * @Region
 */
class Region extends BaseFilter
{
    public const FILTER_KEY = 'region_id';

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

        return $query->whereRelation('customerProperty', 'region_id', $filters[$this->filterKey]);
    }
}
