<?php

namespace App\Repositories\HealthCheck;

use App\Models\HealthCheckConfiguration;
use App\Repositories\BaseDBRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @HealthCheckRepository
 */
class HealthCheckRepository extends BaseDBRepository implements HealthCheckInterface
{
    public function updateOrCreate(array $attributes, array $values): Model|Builder
    {
        return $this->model()->newQuery()->updateOrCreate($attributes, $values);
    }

    protected function model(): Model
    {
        return new HealthCheckConfiguration;
    }
}
