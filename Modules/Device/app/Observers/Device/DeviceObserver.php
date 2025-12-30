<?php

declare(strict_types=1);

namespace Modules\Device\Observers\Device;

use App\Constants\Constants;
use Modules\Device\Constants\StockTypes;
use Modules\Device\Http\Requests\Device\DeviceStockRequestDTO;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceColumnConstant;
use Modules\Device\Models\Concerns\ColumnConstants\DeviceConfigurationColumnConstant;
use Modules\Device\Models\Device;
use Modules\Device\Models\DeviceConfiguration;
use Modules\Device\Services\DeviceRequestService;
use Modules\Device\Services\DeviceStockRequestService;

class DeviceObserver
{
    public const HAS_TELEMETRY = 1 << 1;    // Bit 2

    public const HAS_FLOW_METER = 1 << 0;   // Bit 1

    public function __construct(
        protected DeviceRequestService $deviceRequestService,
        protected DeviceStockRequestService $deviceStockRequestService
    ) {}

    /**
     * Handle the Device "creating" event.
     */
    public function creating(Device $device): void
    {
        $device->stock_type_id = StockTypes::MAP_STOCK_TYPE_CODE[StockTypes::PRODUCTION];
        $device->status_updated_by = $this->deviceRequestService->getStatusUpdatedBy();
        $device->serial_number = $this->generateDeviceSerialNumber($device);
    }

    /**
     * Generate Device Serial Number Based on Device Configuration
     */
    private function generateDeviceSerialNumber(Device $device): string
    {
        $currentYear = now()->format('y');
        $prefix = $this->getDevicePrefix($device);
        $identifier = $this->getDeviceIdentifier($device);
        $lastSerialNumber = $this->getLatestDeviceSerialNumber($device);
        $nextSerialNumber = $this->incrementSerialNumber($lastSerialNumber);
        $lastCode = str_pad((string) $nextSerialNumber, 4, '0', STR_PAD_LEFT);

        return "$prefix-$identifier-$currentYear-$lastCode";
    }

    private function getDevicePrefix(Device $device): string
    {
        $deviceConfigurationId = $device->device_configuration_id;

        $deviceConfiguration = DeviceConfiguration::query()
            ->select([DeviceConfigurationColumnConstant::ID, DeviceConfigurationColumnConstant::TYPE])
            ->where(DeviceConfigurationColumnConstant::ID, $deviceConfigurationId)
            ->first();

        return Constants::DEVICE_CONFIGURATION_CODE[$deviceConfiguration->type];
    }

    /**
     * Generate a unique device identifier based on its device type.
     *
     * This method creates a binary feature mask by checking specific boolean
     * attributes of the Device model (currently, telemetry and flow meter).
     * Each feature is represented by a bit in the mask. The binary mask is then
     * converted to an integer identifier.
     *
     * Features currently used in the mask:
     * - Flow Meter: 1st bit (Device::HAS_FLOW_METER)
     * - Telemetry: 2nd bit (Device::HAS_TELEMETRY)
     *
     * Adding New Features:
     * If a new feature check is added, it should follow this convention:
     * - Assign it to the next available bit position in the binary mask.
     * - For example, if you add a feature `has_new_feature`, it should occupy the 3rd bit:
     *   - 3rd bit: (Device::HAS_NEW_FEATURE)
     *
     * For example:
     * - If the device has only telemetry, the mask will be `10` (2 in decimal).
     * - If the device has only a flow meter, the mask will be `01` (1 in decimal).
     * - If the device has both telemetry and flow meter, the mask will be `11` (3 in decimal).
     *
     * The method ensures that the final identifier is at least 2 digits by padding with leading zeros if needed.
     *
     * @param  Device  $device  The device object that contains feature flags (e.g., telemetry, flow meter).
     * @return string A two-digit integer identifier representing the device's features, padded with leading zeros
     *                if necessary.
     */
    private function getDeviceIdentifier(Device $device): string
    {
        $featureMask = 0;

        if ($device->has_telemetry) {
            $featureMask |= self::HAS_TELEMETRY;
        }
        if ($device->has_flow_meter) {
            $featureMask |= self::HAS_FLOW_METER;
        }

        return str_pad((string) bindec(decbin($featureMask)), 2, '0', STR_PAD_LEFT);
    }

    private function getLatestDeviceSerialNumber(Device $device): string
    {
        return $device->select(DeviceColumnConstant::SERIAL_NUMBER)
            ->where(DeviceColumnConstant::DEVICE_CONFIGURATION_ID, $device->device_configuration_id)
            ->orderByDesc(DeviceColumnConstant::ID)
            ->first()
            ->serial_number;
    }

    private function incrementSerialNumber(string $lastSerialNumber): int
    {
        $numericPart = (substr($lastSerialNumber, -4));
        $lastNumber = is_numeric($numericPart) ? (int) $numericPart : 0;

        return $lastNumber + 1;
    }

    /**
     * Handle the Device "created" event.
     */
    public function created(Device $device): void
    {
        $deviceStockRequestDTO = new DeviceStockRequestDTO;
        $deviceStockRequestDTO->deviceId = $device->id;
        $deviceStockRequestDTO->stockTypeId = StockTypes::MAP_STOCK_TYPE_CODE[StockTypes::PRODUCTION];
        $deviceStockRequestDTO->stockTypeName = StockTypes::PRODUCTION;
        $deviceStockRequestDTO->statusUpdatedBy = $device->status_updated_by;
        $deviceStockRequestDTO->remarks = null;

        $this->deviceStockRequestService->createDeviceStock($deviceStockRequestDTO);

        activity_log('device', $device->id, 'create', $device);
    }

    /**
     * Handle the Device "updating" event.
     */
    public function updating(Device $device): void
    {
        $device->status_updated_by = $this->deviceRequestService->getStatusUpdatedBy();
        if ($device->isDirty([DeviceColumnConstant::DEVICE_CONFIGURATION_ID])) {
            $device->serial_number = $this->generateDeviceSerialNumber($device);
        }
    }

    /**
     * Handle the Device "updated" event.
     */
    public function updated(Device $device): void
    {
        activity_log('device', $device->id, 'update', $device, (object) $device->getOriginal());
    }
}
