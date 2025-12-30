<?php

namespace App\Concerns\Database\Customer;

use App\Models\Scopes\CustomerScope;

trait HasCustomerScope
{
    protected static function bootHasCustomerScope(): void
    {
        static::addGlobalScope(new CustomerScope);
    }
}
