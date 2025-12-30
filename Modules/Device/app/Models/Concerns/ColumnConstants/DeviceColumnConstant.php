<?php

declare(strict_types=1);

namespace Modules\Device\Models\Concerns\ColumnConstants;

interface DeviceColumnConstant
{
    public const ID = 'id';

    public const DEVICE_CONFIGURATION_ID = 'device_configuration_id';

    public const IS_REFURBISHED = 'is_refurbished';

    public const HAS_TELEMETRY = 'has_telemetry';

    public const HAS_FLOW_METER = 'has_flow_meter';

    public const VARIANT = 'variant';

    public const GATEWAY_MODEM_NUMBER = 'gateway_modem_number';

    public const SERIAL_NUMBER = 'serial_number';

    public const TELEMETRY = 'telemetry';

    public const EXTRAS = 'extras';

    public const STOCK_TYPE_ID = 'stock_type_id';

    public const STATUS_UPDATED_BY = 'status_updated_by';

    public const LATITUDE = 'latitude';

    public const LONGITUDE = 'longitude';

    public const LOCATION_UPDATED_AT = 'location_updated_at';
}
