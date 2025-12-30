<?php

namespace Modules\Setting\Models\Concerns\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Modules\Setting\Models\Concerns\ColumnConstants\AlarmTypeColumnConstant;

trait AlarmTypeScope
{
    public function scopeSeverityLevel(Builder $query, ?string $severityLevel = null): Builder
    {
        if (! is_null($severityLevel)) {
            $query->where(AlarmTypeColumnConstant::SEVERITY_LEVEL, $severityLevel);
        }

        return $query;
    }

    public function scopeStatus(Builder $query, ?bool $status = null): Builder
    {
        if (! is_null($status)) {
            $query->where(AlarmTypeColumnConstant::STATUS, $status);
        }

        return $query;
    }

    public function scopeVisibleToCustomer(Builder $query, ?string $visibleToCustomer = null): Builder
    {
        if (! is_null($visibleToCustomer)) {
            $query->where(AlarmTypeColumnConstant::VISIBLE_TO_CUSTOMERS, $visibleToCustomer);
        }

        return $query;
    }

    public function scopeSortBy(Builder $query, ?string $sortBy, ?string $sortDirection): Builder
    {
        return $query->orderBy($sortBy, $sortDirection);
    }
}
