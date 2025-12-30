<?php

namespace Modules\Horticulture\Models\Concerns\ColumnConstants;

interface DailyMessageColumnConstant
{
    public const UDOSE_AG_ID = 'udose_ag_id';

    public const MESSAGE_DATE = 'message_date';

    public const LATITUDE = 'latitude';

    public const LONGITUDE = 'longitude';

    public const LOWEST_BATTERY_VOLTAGE = 'lowest_battery_voltage';

    public const HIGHEST_BATTERY_VOLTAGE = 'highest_battery_voltage';

    public const HIGHEST_SOLAR_VOLTAGE = 'highest_solar_voltage';

    public const UPTIME_TODAY = 'uptime_today';

    public const TELEMETRY_MAJOR_VERSION = 'telemetry_major_version';

    public const TELEMETRY_MINOR_VERSION = 'telemetry_minor_version';

    public const BOARD_FIRMWARE_MAJOR_VERSION = 'board_firmware_major_version';

    public const BOARD_FIRMWARE_MINOR_VERSION = 'board_firmware_minor_version';
}
