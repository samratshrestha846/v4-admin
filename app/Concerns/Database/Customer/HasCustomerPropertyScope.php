<?php

namespace App\Concerns\Database\Customer;

use App\Models\Scopes\CustomerPropertyScope;

trait HasCustomerPropertyScope
{
    protected static function bootHasCustomerPropertyScope(): void
    {
        static::addGlobalScope(new CustomerPropertyScope);
    }
}
