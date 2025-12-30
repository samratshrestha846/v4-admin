<?php

declare(strict_types=1);

namespace Modules\Device\Services;

use App\Constants\Status;
use App\Services\RequestServices\BaseRequestService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Collection as DataCollection;
use Modules\Device\Http\Resources\DeviceConfiguration\DeviceConfigurationResource;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceConfigurationColumnConstant;
use Modules\Device\Repositories\DeviceConfiguration\DeviceConfigurationInterface;

class DeviceConfigurationRequestService extends BaseRequestService
{
    public function __construct(protected DeviceConfigurationInterface $deviceConfigurationInterface)
    {
        $this->jsonResource = new DeviceConfigurationResource([]);
    }

    public function getDeviceConfigurations(Request $request): Collection|DataCollection|array
    {
        return $this->collectionToResource(
            $this->deviceConfigurationInterface->getAll(
                function ($builder) {
                    $builder->select(
                        [
                            DeviceConfigurationColumnConstant::ID,
                            DeviceConfigurationColumnConstant::NAME,
                            DeviceConfigurationColumnConstant::TAGS,
                            DeviceConfigurationColumnConstant::TYPE,
                            DeviceConfigurationColumnConstant::VARIANTS,
                        ]
                    )->where(DeviceConfigurationColumnConstant::STATUS, Status::ACTIVE);
                }
            )
        );
    }
}
