<?php

namespace App\Repositories\CustomerProperty;

use App\Repositories\BaseDBRepository;
use Closure;
use Illuminate\Database\Eloquent\Collection;
use Modules\Customer\Models\CustomerProperty;

class CustomerPropertyRepository extends BaseDBRepository implements CustomerPropertyRepositoryInterface
{
    public function customerPropertiesByIds(array $customerPropertiesIds, ?Closure $callback = null): Collection
    {
        $query = $this->model()->whereIn('id', $customerPropertiesIds);
        if (! is_null($callback)) {
            $callback($query);
        }

        return $query->get();
    }

    protected function model(): CustomerProperty
    {
        return new CustomerProperty;
    }
}
