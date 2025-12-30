<?php

use App\Constants\ErrorCode;

return [

    ErrorCode::PUMP_RUN_TIME_EXCEEDED => 'PUMP_RUN_TIME_EXCEEDED',
    ErrorCode::NUTRIENT_FLOW_WHEN_UNIT_NOT_DOSING => 'NUTRIENT_FLOW_WHEN_NOT_DOSING',
    ErrorCode::DOSER_BATTERY_LOW => 'BATTERY_LOW',
    ErrorCode::DOSER_CONDUCTIVITY_ABOVE_ALARM_LEVEL => 'CONDUCTIVITY_ABOVE_ALARM_LEVEL',
    ErrorCode::DOSER_COMMUNICATION_LOST => 'CONDUCTIVITY_SENSOR_COMMUNICATION_LOST.',
    ErrorCode::AUTO_CALIBRATION_FAILED => 'AUTO_CALIBRATION_FAILED',
    ErrorCode::DOSER_CANNOT_DETECT_NUTRIENT => 'DOSER_CANNOT_DETECT_NUTRIENT',
    ErrorCode::DOSE_LIMIT_SKIPPED => 'DOSE_LIMIT_SKIPPED',
    ErrorCode::WATER_FLOW_LIMIT_EXCEED => 'WATER_FLOW_LIMIT_EXCEED',
    ErrorCode::MEMORY_ERROR => 'MEMORY_ERROR',
    ErrorCode::UNSTEADY_DOSING => 'UNSTEADY_DOSING',
    ErrorCode::CONDUCTIVITY_SPIKE_NOT_DETECTED => 'CONDUCTIVITY_SPIKE_NOT_DETECTED',
    ErrorCode::UNEXPECTED_PULSING => 'UNEXPECTED_PULSING',
    ErrorCode::FAILED_TO_MEET_DOSING_TARGET => 'FAILED_TO_MEET_DOSING_TARGET',

    'message' => [
        ErrorCode::PUMP_RUN_TIME_EXCEEDED => 'Pump Runtime Alarm - The pump cannot move enough nutrient',
        ErrorCode::NUTRIENT_FLOW_WHEN_UNIT_NOT_DOSING => 'Unplanned nutrient flow detected',
        ErrorCode::DOSER_BATTERY_LOW => 'Battery Voltage is too low to dose reliably',
        ErrorCode::DOSER_CONDUCTIVITY_ABOVE_ALARM_LEVEL => 'Conductivity reading has exceeded the alarm level',
        ErrorCode::DOSER_COMMUNICATION_LOST => 'Conductivity sensor has stopped communicating with the doser',
        ErrorCode::AUTO_CALIBRATION_FAILED => 'Auto calibration error (obsolete)',
        ErrorCode::DOSER_CANNOT_DETECT_NUTRIENT => 'No nutrient alarm - The pump failed to move any nutrient',
        ErrorCode::DOSE_LIMIT_SKIPPED => 'Conductivity reading has exceeded the skip level',
        ErrorCode::WATER_FLOW_LIMIT_EXCEED => 'Hourly water flow limit exceeded',
        ErrorCode::MEMORY_ERROR => 'Memory error - DIT Technicians will check and reset settings',
        ErrorCode::UNSTEADY_DOSING => 'Unsteady dosing detected',
        ErrorCode::CONDUCTIVITY_SPIKE_NOT_DETECTED => 'Conductivity spike not detected',
        ErrorCode::UNEXPECTED_PULSING => 'Unexpected pulsing. Check Nutrient Meter',
        ErrorCode::FAILED_TO_MEET_DOSING_TARGET => 'Failed to meet dosing target',
    ],
];
