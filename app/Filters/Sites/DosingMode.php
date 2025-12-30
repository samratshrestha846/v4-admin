<?php

namespace App\Filters\Sites;

use App\Filters\BaseFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class DosingMode extends BaseFilter
{
    public const FILTER_KEY = 'dosing_mode';

    public function __construct()
    {
        parent::__construct(self::FILTER_KEY);
    }

    /**
     * {@inheritDoc}
     */
    public function applyFilter(Builder $query, Request $request): Builder
    {
        $filters = $request->get($this->getBaseFilterKey());
        if (empty($filters[$this->filterKey])) {
            return $query;
        }

        return $query->whereRelation('latestSetting', 'dosing_mode', $filters[$this->filterKey]);
    }
}
