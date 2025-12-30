<?php

namespace Modules\Note\Repositories;

use App\Repositories\BaseDBRepository;
use Modules\Note\Models\DeviceMaintenance;

class DeviceMaintenanceRepository extends BaseDBRepository implements DeviceMaintenanceRepositoryInterface
{
    protected function model(): DeviceMaintenance
    {
        return new DeviceMaintenance;
    }
}
