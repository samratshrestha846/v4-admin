<?php

declare(strict_types=1);

namespace Modules\Device\Repositories\DeviceStock;

use App\Repositories\BaseDBRepositoryInterface;
use Closure;
use Illuminate\Database\Eloquent\Collection;

interface DeviceStockInterface extends BaseDBRepositoryInterface
{
    public function getDeviceLog(?Closure $closure = null): Collection;
}
