<?php

namespace Modules\Horticulture\Listeners;

use App\Constants\Status;
use Illuminate\Contracts\Auth\Authenticatable;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use Modules\Auth\Models\User;
use Modules\Device\Constants\StockTypes;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceColumnConstant;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceStockColumnConstant;
use Modules\Device\Models\Concerns\ColumnConstants\StockTypeColumnConstant;
use Modules\Device\Models\Device;
use Modules\Device\Models\DeviceStock;
use Modules\Device\Models\StockType;
use Modules\Horticulture\Events\UdoseAgCreated;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgInstallationColumnConstant;
use Modules\Horticulture\Models\UDoseAg;
use Modules\Horticulture\Models\UDoseAgInstallation;

class UdoseAgCreatedListener
{
    /**
     * Create the event listener.
     */
    public function __construct() {}

    /**
     * Handle the event.
     */
    public function handle(UdoseAgCreated $event): void
    {
        $udoseAg = $event->getUdoseAg();
        $user = $event->getUser();

        if ($udoseAg->device_id) {
            $this->updateDeviceStock($udoseAg, $user);
            $this->updateDevice($udoseAg, $user);
            $this->createInstallationHistory($udoseAg, $user);
        }

        activity_log('udose-ag', $udoseAg->id, 'create', $udoseAg);
    }

    protected function updateDeviceStock(UdoseAg $udoseAg, Authenticatable $user): void
    {
        DeviceStock::create([
            DeviceStockColumnConstant::DEVICE_ID => $udoseAg->device_id,
            DeviceStockColumnConstant::STOCK_TYPE_ID => ($udoseAg->status === Status::PROVISIONED)
                ? $this->getStockTypeId(StockTypes::INSTALLATION_AWAITING)
                : $this->getStockTypeId(StockTypes::INSTALLED),
            DeviceStockColumnConstant::STOCK_TYPE_NAME => ($udoseAg->status === Status::PROVISIONED)
                ? StockTypes::INSTALLATION_AWAITING
                : StockTypes::INSTALLED,
            DeviceStockColumnConstant::STATUS_UPDATED_BY => $this->getStatusUpdatedBy($user),
        ]);
    }

    protected function getStockTypeId(string $stockTypeName): int
    {
        return StockType::where(StockTypeColumnConstant::NAME, $stockTypeName)->first()?->id;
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

    private function updateDevice(UDoseAg $udoseAg, Authenticatable $user): void
    {
        $device = Device::query()->find($udoseAg->device_id);
        $stockTypeId = $this->getStockTypeId(StockTypes::INSTALLED);
        if ($device) {
            $device->update([
                DeviceColumnConstant::STOCK_TYPE_ID => $stockTypeId,
                DeviceColumnConstant::STATUS_UPDATED_BY => $this->getStatusUpdatedBy($user),
            ]);
        }
    }

    private function createInstallationHistory(
        UDoseAg $UDoseAg,
        Authenticatable $user
    ): void {
        UDoseAgInstallation::create([
            UDoseAgInstallationColumnConstant::CUSTOMER_ID => $UDoseAg->customer_id,
            UDoseAgInstallationColumnConstant::DEVICE_ID => $UDoseAg->device_id,
            UDoseAgInstallationColumnConstant::ACTION => UDoseAgInstallation::ACTION_TYPE_INSTALLED,
            UDoseAgInstallationColumnConstant::PERFORMER_ID => $user->id,

        ]);
    }
}
