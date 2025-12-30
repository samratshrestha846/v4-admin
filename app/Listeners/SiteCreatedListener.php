<?php

namespace App\Listeners;

use App\Constants\Constants;
use App\Constants\Status;
use App\Events\SiteCreated;
use App\Models\HealthCheckConfiguration;
use App\Repositories\HealthCheck\HealthCheckInterface;
use Illuminate\Contracts\Auth\Authenticatable;
use Modules\Device\Constants\StockTypes;
use Modules\Device\Models\Device;
use Modules\Device\Models\DeviceStock;
use Modules\Device\Models\StockType;
use Modules\Site\Models\Site;

/**
 * @SiteCreatedListener
 */
class SiteCreatedListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct(protected HealthCheckInterface $healthCheck) {}

    /**
     * Handle the event.
     */
    public function handle(SiteCreated $event): void
    {
        $site = $event->getSite();
        $user = $event->getUser();
        if ($site->device_id) {
            $this->updateDeviceStock($site, $user);
            $this->updateDevice($site, $user);
        }
        $this->setDefaultHealthCheckSettings($site);

        activity_log('site', $site->id, 'create', $site);
    }

    protected function updateDeviceStock(Site $site, Authenticatable $user): void
    {
        DeviceStock::create([
            'device_id' => $site->device_id,
            'stock_type_id' => $this->getStockTypeId($site->status === Status::PROVISIONED ? StockTypes::INSTALLATION_AWAITING : StockTypes::INSTALLED),
            'stock_type_name' => ($site->status === Status::PROVISIONED) ? StockTypes::INSTALLATION_AWAITING : StockTypes::INSTALLED,
            'status_updated_by' => $this->getStatusUpdatedBy($user),
        ]);
    }

    protected function getStockTypeId(string $stockTypeName): int
    {
        return StockType::where('name', $stockTypeName)->first()?->id;
    }

    protected function getStatusUpdatedBy(Authenticatable $user): array
    {
        return [
            'id' => $user->id,
            'first_name' => $user->first_name,
            'last_name' => $user->last_name,
            'email' => $user->email,
        ];
    }

    protected function updateDevice(Site $site, Authenticatable $user): void
    {
        $device = Device::find($site->device_id);
        $stockTypeId = $site->status === Status::PROVISIONED ? $this->getStockTypeId(StockTypes::INSTALLATION_AWAITING) : $this->getStockTypeId(StockTypes::INSTALLED);
        $device?->update([
            'stock_type_id' => $stockTypeId,
            'status_updated_by' => $this->getStatusUpdatedBy($user),
        ]);
    }

    protected function setDefaultHealthCheckSettings(Site $site): void
    {
        if ($site->installation_type === Constants::CONFIGURATION_UDOSE) {
            $defaultAttributes = HealthCheckConfiguration::$defaultSettings;
            $defaultAttributes['site_id'] = $site->id;
            $this->healthCheck->create($defaultAttributes);
        }
    }
}
