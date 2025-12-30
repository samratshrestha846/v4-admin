<?php

namespace App\Filters\Sites;

use App\Filters\BaseFilter;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * @CreditExpiry
 */
class CreditExpiry extends BaseFilter
{
    public const FILTER_KEY = 'creditExpiry';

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

        $availableFilters = explode(',', $filters[$this->filterKey]);

        return $query->where(function ($query) use ($availableFilters) {
            foreach ($availableFilters as $availableFilter) {
                $now = Carbon::now();
                if ($availableFilter === 'expired') {
                    $query->orWhereDate('credit_until', '<', $now->toDateString());
                }

                if ($availableFilter === 'expiring-this-week') {
                    $query->orWhere(function ($q) use ($now) {
                        $q->whereDate('credit_until', '>', $now->toDateString())
                            ->whereDate('credit_until', '<', $now->addWeek()->toDateString());
                    });
                }

                if ($availableFilter === 'expiring-this-month') {
                    $query->orWhere(function ($q) use ($now) {
                        $q->whereDate('credit_until', '>', $now->toDateString())
                            ->whereDate('credit_until', '<', $now->addMonth()->toDateString());
                    });
                }
            }
        });
    }
}
