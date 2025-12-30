<?php

namespace App\Filters\Sites;

use App\Filters\BaseFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * @State
 */
class State extends BaseFilter
{
    public const FILTER_KEY = 'state';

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

        // @Todo: Udose list frontend to check and update code
        return $query->whereHas('customerProperty', function (Builder $query) use ($filters) {
            $query->whereRelation('region', 'state', $filters[$this->filterKey]);
        });
    }
}
