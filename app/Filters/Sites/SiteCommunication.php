<?php

namespace App\Filters\Sites;

use App\Filters\BaseFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * @SiteCommunication
 */
class SiteCommunication extends BaseFilter
{
    public const FILTER_KEY = 'communication';

    public function __construct()
    {
        parent::__construct(self::FILTER_KEY);
    }

    /**
     * @param  array  $filters
     */
    public function applyFilter(Builder $query, Request $request): Builder
    {
        $filters = $request->get($this->getBaseFilterKey());
        if (empty($filters[$this->filterKey])) {
            return $query;
        }

        $availableFilters = explode(',', $filters[$this->filterKey]);

        return $query->where(function ($query) use ($availableFilters) {
            foreach ($availableFilters as $communication) {
                if ($communication === 'alarmed') {
                    $query->orWhere('is_alarmed', true);
                }
                if ($communication === 'running') {
                    $query->orWhere('is_running', true);
                }
                if ($communication === 'stopped') {
                    $query->orWhere('is_running', false);
                }
            }
        });
    }
}
