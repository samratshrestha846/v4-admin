<?php

namespace App\Filters\Sites;

use App\Filters\BaseFilter;
use App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerPropertyColumnConstant;

/**
 * @Customer
 */
class Customer extends BaseFilter
{
    public const FILTER_KEY = 'customer_id';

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

        $customerProperties = $this->getCustomerPropertyIdsByCustomerId($filters[$this->filterKey]);

        return $query->whereIn(SiteColumnConstant::CUSTOMER_PROPERTY_ID, $customerProperties);

    }

    private function getCustomerPropertyIdsByCustomerId($customerId): array
    {
        return \Modules\Customer\Models\CustomerProperty::query()
            ->where(CustomerPropertyColumnConstant::CUSTOMER_ID, $customerId)
            ->pluck(CustomerPropertyColumnConstant::ID)
            ->toArray();
    }
}
