<?php

declare(strict_types=1);

namespace Modules\Device\Repositories\DeviceStock;

use App\Repositories\BaseDBRepository;
use Closure;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Modules\Device\Models\DeviceStock;

class DeviceStockRepository extends BaseDBRepository implements DeviceStockInterface
{
    public function getDeviceLog(?Closure $closure = null): Collection
    {
        return $this->model()
            ->newQuery()
            ->get();
    }

    protected function model(): Model
    {
        return new DeviceStock;
    }
}
