<?php

declare(strict_types=1);

namespace Modules\Device\Repositories\Device;

use App\Repositories\BaseDBRepository;
use App\Repositories\CriteriaInterface;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Modules\Device\Models\Device;

class DeviceRepository extends BaseDBRepository implements DeviceRepositoryInterface
{
    public function getExportQuery(?Closure $closure = null, CriteriaInterface ...$criterias): Builder
    {
        $query = $this->model()->newQuery();
        if ($closure instanceof Closure) {
            $closure($query);
        }

        foreach ($criterias as $criteria) {
            $criteria->apply($query);
        }

        return $query;
    }

    protected function model(): Device
    {
        return new Device;
    }

    public function getDeviceCountByStockType(): Collection|array
    {
        return $this->model()->newQuery()
            ->select(DB::raw('count(id) as device_count, stock_type_id, (select stock_types.name from stock_types where stock_types.id = devices.stock_type_id) as stock_type_name'))
            ->groupBy('stock_type_id')
            ->get();
    }
}
