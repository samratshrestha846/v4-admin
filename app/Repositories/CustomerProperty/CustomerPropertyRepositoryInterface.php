<?php

namespace App\Repositories\CustomerProperty;

use App\Repositories\BaseDBRepositoryInterface;
use Closure;
use Illuminate\Database\Eloquent\Collection;

interface CustomerPropertyRepositoryInterface extends BaseDBRepositoryInterface
{
    public function customerPropertiesByIds(array $customerPropertiesIds, ?Closure $callback = null): Collection;
}
