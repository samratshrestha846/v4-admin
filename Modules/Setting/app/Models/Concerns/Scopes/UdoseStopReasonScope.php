<?php

declare(strict_types=1);

namespace Modules\Setting\Models\Concerns\Scopes;

use Illuminate\Database\Eloquent\Builder;

trait UdoseStopReasonScope
{
    public function scopeForCustomer(Builder $query, ?int $customerId = null): Builder
    {
        if (! is_null($customerId)) {
            $query->whereHas('site.customerProperty.customer', function (Builder $query) use ($customerId) {
                $query->where('id', $customerId);
            });
        }

        return $query;
    }

    public function scopeForCustomerProperty(Builder $query, ?int $customerPropertyId = null): Builder
    {
        if (! is_null($customerPropertyId)) {
            $query->whereHas('site.customerProperty', function (Builder $query) use ($customerPropertyId) {
                $query->where('id', $customerPropertyId);
            });
        }

        return $query;
    }

    public function scopeForSite(Builder $query, ?int $siteId = null): Builder
    {
        if (! is_null($siteId)) {
            $query->where('site_id', $siteId);
        }

        return $query;
    }

    public function scopeSortBy(Builder $query, ?string $sort, ?string $direction): Builder
    {
        $query->orderBy($sort, $direction);

        return $query;
    }

    public function scopeForCreatedDate(Builder $query, string $dateFrom, string $dateTo): Builder
    {
        $query->whereBetween('created_at', [$dateFrom, $dateTo]);

        return $query;
    }
}
