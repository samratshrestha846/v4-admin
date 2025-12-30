<?php

namespace App\Enums;

enum SettingKey: string
{
    case UDOSE_STOP = 'udose_stop';
    case UDOSE_START = 'udose_start';
    case UDOSE_ACTION = 'udose_action';
    case UDOSE_CHANGE_DOSE = 'udose_change_dose';
    case UDOSE_CHANGE_PUMP_ROUTINE = 'udose_change_pump_runtime';
    case UDOSE_CHANGE_TRIGGER = 'udose_change_trigger';
    case SUPPLEMENT_CONCENTRATION = 'nutrient_concentration';
    case ANIMAL_HEAD_COUNT = 'livestock_count';
    case NUTRIENT_TANK_CURRENT_LEVEL = 'nutrient_tank_current_level';
    case CONDUCTIVITY_SKIP_LEVEL = 'conductivity_skip_level';
    case CONDUCTIVITY_ALARM_LEVEL = 'conductivity_alarm_level';
    case CONDUCTIVITY_SKIP_LIMIT = 'conductivity_skip_limit';
    case ONE_HOUR_WATER_FLOW_LIMIT = 'water_flow_limit_per_hr';
    case TARGET_DOSE = 'target_dose';
    case TRIGGER_POINT = 'trigger_point';
    case NUTRIENT_TANK_CAPACITY = 'nutrient_tank_capacity';
    case NUTRIENT_TANK_HEIGHT = 'nutrient_tank_height';
    case CONDUCTIVITY_PROBE_MODE = 'conductivity_probe_mode';
    case NUTRIENT_PROBE_MODE = 'nutrient_probe_mode';
    case TELEMETRY_MODE = 'telemetry_mode';
    case DOSING_MODE = 'dosing_mode';
    case WATER_METER_PPL = 'water_meter_ppl_or_lpp';
    case NUTRIENT_METER_PPL = 'nutrient_meter_ppl';
    case DOSE_RUNTIME = 'dose_runtime';
    case MAX_PUMP_RUNTIME = 'max_pump_runtime';
    case ML_WHILE_ALARM_PUMP_OFF = 'ml_while_pump_off_alarm';
    case TELEMETRY_MAJOR_VERSION = 'telemetry_major_version';
    case DEMAND_MESSAGE_PACKET = 'demand_message_packet';
    case PING_UDOSE_DEVICE = 'ping_udose_device';
    case NEW_NUTRIENT_SELECTION = 'new_nutrient_selection';
    case NUTRIENT_SELECTION = 'nutrient_selection';
    case PRIME_DOSER = 'prime_doser';
    case REBOOT_BOARD = 'reboot_board';
    case CLEAR_ALARM = 'clear_alarm';
    case UPDATE_LOCATION = 'update_location';
    case REBOOT_COMMUNICATION_MODEM = 'reboot_communication_modem';

    public static function avoidableKeys(): array
    {
        return [
            self::UDOSE_ACTION,
            self::UPDATE_LOCATION,
            self::DEMAND_MESSAGE_PACKET,
            self::REBOOT_COMMUNICATION_MODEM,
            self::REBOOT_BOARD,
            self::PRIME_DOSER,
            self::CLEAR_ALARM,
        ];
    }
}
