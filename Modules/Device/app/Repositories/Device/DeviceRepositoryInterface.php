<?php

declare(strict_types=1);

namespace Modules\Device\Repositories\Device;

use App\Repositories\BaseDBRepositoryInterface;
use App\Repositories\CriteriaInterface;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

interface DeviceRepositoryInterface extends BaseDBRepositoryInterface
{
    public function getExportQuery(?Closure $closure = null, CriteriaInterface ...$criterias): Builder;

    public function getDeviceCountByStockType(): Collection|array;
}
