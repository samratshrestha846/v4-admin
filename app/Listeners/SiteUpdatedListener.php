<?php

namespace App\Listeners;

use App\Constants\Status;
use App\Events\SiteUpdated;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Str;
use Modules\Device\Constants\StockTypes;
use Modules\Device\Models\Device;
use Modules\Device\Models\DeviceStock;
use Modules\Device\Models\StockType;
use Modules\Site\Models\Site;

/**
 * @SiteUpdatedListener
 */
class SiteUpdatedListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct() {}

    /**
     * Handle the event.
     */
    public function handle(SiteUpdated $event): void
    {
        $site = $event->getSite();
        $oldValue = $event->getOldSiteValue();

        $this->updateDeviceStock($site, $oldValue, $event->getUser());

        activity_log('site', $site->id, 'update', $site, $oldValue);
    }

    protected function updateDeviceStock(Site $site, Site $oldSite, Authenticatable $user): void
    {
        // Stock type remain same for test sites
        if ($this->isTestSite($site)) {
            return;
        }

        // Both device id are same, no need to updated stock type
        if ($this->isSameDevice($site, $oldSite) && $site->status === $oldSite->status) {
            return;
        }

        if ($this->isSameDevice($site, $oldSite) && $site->status !== $oldSite->status && $oldSite->status === Status::PROVISIONED && $site->status === Status::ACTIVE) {
            $this->updateStockForNewDevice($site, $user);

            return;
        }

        // New Device Attached to old site
        $this->updateStockForNewDevice($site, $user);

        // update old devices stock type from installed to F.I
        $this->updateStockForOldDevice($oldSite, $user);
    }

    protected function isTestSite(Site $site): bool
    {
        return $site->status === Status::TEST_SITE;
    }

    protected function isSameDevice(Site $site, Site $oldSite): bool
    {
        return $site->device_id === $oldSite->device_id;
    }

    protected function updateStockForNewDevice(Site $site, Authenticatable $user): void
    {
        if ($site->device_id !== null) {
            $this->updateDeviceStockAndDevice($site->device_id, $site->status === Status::PROVISIONED ? StockTypes::INSTALLATION_AWAITING : StockTypes::INSTALLED, $user);
        }
    }

    protected function updateDeviceStockAndDevice(int $deviceId, string $stockTypeName, Authenticatable $user): void
    {
        $stockTypeId = StockType::where('slug', Str::slug($stockTypeName))->first()?->id;
        $this->deviceStock($deviceId, $stockTypeId, $stockTypeName, $user);
        $this->updateDevice($deviceId, $stockTypeId, $user);
    }

    protected function deviceStock(int $deviceId, ?int $stockTypeId, string $stockTypeName, Authenticatable $user): void
    {
        DeviceStock::create([
            'device_id' => $deviceId,
            'stock_type_id' => $stockTypeId,
            'stock_type_name' => $stockTypeName,
            'status_updated_by' => $this->getStatusUpdatedBy($user),
        ]);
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

    private function updateDevice(int $deviceId, int $stockTypeId, Authenticatable $user): void
    {
        $device = Device::query()->find($deviceId);
        if ($device) {
            $device->update([
                'stock_type_id' => $stockTypeId,
                'status_updated_by' => $this->getStatusUpdatedBy($user),
            ]);
        }
    }

    protected function updateStockForOldDevice(Site $oldSite, Authenticatable $user): void
    {
        if ($oldSite->device_id !== null) {
            $this->updateDeviceStockAndDevice($oldSite->device_id, $oldSite->status === Status::PROVISIONED ? StockTypes::READY : StockTypes::FACTORY_INCOMING, $user);
        }
    }
}
