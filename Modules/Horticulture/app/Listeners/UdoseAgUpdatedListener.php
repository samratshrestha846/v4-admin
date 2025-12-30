<?php

namespace Modules\Horticulture\Listeners;

use App\Constants\Status;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Str;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use Modules\Auth\Models\User;
use Modules\Device\Constants\StockTypes;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceColumnConstant;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceStockColumnConstant;
use Modules\Device\Models\Device;
use Modules\Device\Models\DeviceStock;
use Modules\Device\Models\StockType;
use Modules\Horticulture\Events\UdoseAgUpdated;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgInstallationColumnConstant;
use Modules\Horticulture\Models\UDoseAg;
use Modules\Horticulture\Models\UDoseAgInstallation;

class UdoseAgUpdatedListener
{
    /**
     * Create the event listener.
     */
    public function __construct() {}

    /**
     * Handle the event.
     */
    public function handle(UdoseAgUpdated $event): void
    {
        $udoseAg = $event->getUdoseAg();
        $oldUdoseAg = $event->getOldUdoseAg();

        $this->updateDeviceStock($udoseAg, $oldUdoseAg, $event->getUser());

        activity_log('udose-ag', $udoseAg->id, 'update', $udoseAg, $oldUdoseAg);
    }

    private function updateDeviceStock(UDoseAg $udoseAg, UDoseAg $oldUdoseAg, Authenticatable $user): void
    {
        // Stock type remain same for test sites
        if ($this->isTestSite($udoseAg)) {
            return;
        }

        // Both device id are same, no need to updated stock type
        if ($this->isSameDevice($udoseAg, $oldUdoseAg)) {
            return;
        }

        // New Device Attached to old site
        $this->updateForNewDevice($udoseAg, $user);

        // update old devices stock type from installed to F.I
        $this->updateForOldDevice($oldUdoseAg, $user);
    }

    protected function isTestSite(UDoseAg $site): bool
    {
        return $site->status === Status::TEST_SITE;
    }

    private function isSameDevice(UDoseAg $udoseAg, UDoseAg $oldUdoseAg): bool
    {
        return $udoseAg->device_id === $oldUdoseAg->device_id;
    }

    private function updateForNewDevice(UDoseAg $udoseAg, Authenticatable $user): void
    {
        $this->createInstallationHistory($udoseAg, $user, UDoseAgInstallation::ACTION_TYPE_INSTALLED);
        if ($udoseAg->device_id !== null) {
            $this->updateDeviceStockAndDevice(
                $udoseAg->device_id,
                $udoseAg->status === Status::PROVISIONED
                    ? StockTypes::INSTALLATION_AWAITING
                    : StockTypes::INSTALLED,
                $user
            );
        }
    }

    private function createInstallationHistory(
        UDoseAg $UDoseAg,
        Authenticatable $user,
        string $type
    ): void {
        UDoseAgInstallation::create([
            UDoseAgInstallationColumnConstant::CUSTOMER_ID => $UDoseAg->customer_id,
            UDoseAgInstallationColumnConstant::DEVICE_ID => $UDoseAg->device_id,
            UDoseAgInstallationColumnConstant::ACTION => $type,
            UDoseAgInstallationColumnConstant::PERFORMER_ID => $user->id,

        ]);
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
            DeviceStockColumnConstant::DEVICE_ID => $deviceId,
            DeviceStockColumnConstant::STOCK_TYPE_ID => $stockTypeId,
            DeviceStockColumnConstant::STOCK_TYPE_NAME => $stockTypeName,
            DeviceStockColumnConstant::STATUS_UPDATED_BY => $this->getStatusUpdatedBy($user),
        ]);
    }

    protected function getStatusUpdatedBy(Authenticatable $user): array
    {
        /** @var User $user */
        return [
            UserColumnConstant::ID => $user->id,
            UserColumnConstant::FIRST_NAME => $user->first_name,
            UserColumnConstant::LAST_NAME => $user->last_name,
            UserColumnConstant::EMAIL => $user->email,
        ];
    }

    private function updateDevice(int $deviceId, int $stockTypeId, Authenticatable $user): void
    {
        $device = Device::query()->find($deviceId);
        if ($device) {
            $device->update([
                DeviceColumnConstant::STOCK_TYPE_ID => $stockTypeId,
                DeviceColumnConstant::STATUS_UPDATED_BY => $this->getStatusUpdatedBy($user),
            ]);
        }
    }

    private function updateForOldDevice(UDoseAg $oldUdoseAg, Authenticatable $user): void
    {
        $this->createInstallationHistory($oldUdoseAg, $user, UDoseAgInstallation::ACTION_TYPE_REMOVED);
        if ($oldUdoseAg->device_id !== null) {
            $this->updateDeviceStockAndDevice(
                $oldUdoseAg->device_id,
                $oldUdoseAg->status === Status::PROVISIONED
                    ? StockTypes::READY
                    : StockTypes::FACTORY_INCOMING,
                $user
            );
        }
    }
}
