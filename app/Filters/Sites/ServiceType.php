<?php

namespace App\Filters\Sites;

use App\Filters\BaseFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ServiceType extends BaseFilter
{
    public const FILTER_KEY = 'credit_type';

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

        return $query->where('credit_type', $filters[$this->filterKey]);
    }
}
