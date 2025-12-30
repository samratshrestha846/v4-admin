<?php

namespace App\Models\Concerns\ColumnConstants;

interface UdoseRecordSettingColumnConstant
{
    public const ID = 'id';

    public const SITE_ID = 'site_id';

    public const MESSAGE_DATE = 'message_date';

    public const WATER_METER_PPL_OR_LPP = 'water_meter_ppl_or_lpp';

    public const NUTRIENT_METER_PPL = 'nutrient_meter_ppl';

    public const DOSING_MODE = 'dosing_mode';

    public const NUTRIENT_PROBE_MODE = 'nutrient_probe_mode';

    public const CONDUCTIVITY_PROBE_MODE = 'conductivity_probe_mode';

    public const TELEMETRY_MODE = 'telemetry_mode';

    public const TRIGGER_POINT = 'trigger_point';

    public const TARGET_DOSE = 'target_dose';

    public const DOSE_RUNTIME = 'dose_runtime';

    public const MAX_PUMP_RUNTIME = 'max_pump_runtime';

    public const ML_WHILE_PUMP_OFF_ALARM = 'ml_while_pump_off_alarm';

    public const NUTRIENT_TANK_CAPACITY = 'nutrient_tank_capacity';

    public const NUTRIENT_TANK_HEIGHT = 'nutrient_tank_height';

    public const NUTRIENT_TANK_CURRENT_LEVEL = 'nutrient_tank_current_level';

    public const CONDUCTIVITY_SKIP_LEVEL = 'conductivity_skip_level';

    public const CONDUCTIVITY_ALARM_LEVEL = 'conductivity_alarm_level';

    public const CONDUCTIVITY_SKIP_LIMIT = 'conductivity_skip_limit';

    public const SUPPLEMENT_ID = 'supplement_id';

    public const NUTRIENT_CONCENTRATION = 'nutrient_concentration';

    public const LIVESTOCK_COUNT = 'livestock_count';

    public const TELEMETRY_MAJOR_VERSION = 'telemetry_major_version';

    public const BOARD_FIRMWARE_YEAR = 'board_firmware_year';

    public const BOARD_FIRMWARE_MONTH = 'board_firmware_month';

    public const BOARD_FIRMWARE_DAY = 'board_firmware_day';

    public const WATER_FLOW_UNIT = 'water_flow_unit';

    public const WATER_FLOW_LIMIT_PER_HR = 'water_flow_limit_per_hr';

    public const RECENT_STARTUP = 'recent_startup';

    public const EXTERNAL_DEVICE_ID = 'external_device_id';

    public const SITE_SUPPLEMENT_ID = 'site_supplement_id';

    public const SUPPLEMENT_DENSITY = 'supplement_density';
}
