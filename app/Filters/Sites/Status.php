<?php

namespace App\Filters\Sites;

use App\Constants\Status as StatusConstants;
use App\Filters\BaseFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * @Status
 */
class Status extends BaseFilter
{
    public const FILTER_KEY = 'status';

    public function __construct()
    {
        parent::__construct(self::FILTER_KEY);
    }

    public function applyFilter(Builder $query, Request $request): Builder
    {
        if (! $filters = $request->get($this->getBaseFilterKey())) {
            return $query->where('status', StatusConstants::ACTIVE);
        }

        if (! isset($filters[$this->filterKey])) {
            return $query->where('status', StatusConstants::ACTIVE);
        }

        return $query->where('status', $filters[$this->filterKey]);
    }
}
