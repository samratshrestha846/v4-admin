<?php

namespace App\Repositories\HealthCheck;

use App\Repositories\BaseDBRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @HealthCheckInterface
 */
interface HealthCheckInterface extends BaseDBRepositoryInterface
{
    public function updateOrCreate(array $attributes, array $values): Model|Builder;
}
