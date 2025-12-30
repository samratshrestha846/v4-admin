<?php

declare(strict_types=1);

namespace Modules\Device\Repositories\DeviceConfiguration;

use App\Repositories\BaseDBRepository;
use Modules\Device\Models\DeviceConfiguration;

class DeviceConfigurationRepository extends BaseDBRepository implements DeviceConfigurationInterface
{
    protected function model(): DeviceConfiguration
    {
        return new DeviceConfiguration;
    }
}
