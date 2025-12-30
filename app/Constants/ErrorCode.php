<?php

namespace App\Constants;

class ErrorCode
{
    public const PUMP_RUN_TIME_EXCEEDED = 1;

    public const NUTRIENT_FLOW_WHEN_UNIT_NOT_DOSING = 2;

    public const DOSER_BATTERY_LOW = 3;

    public const DOSER_CONDUCTIVITY_ABOVE_ALARM_LEVEL = 4;

    public const DOSER_COMMUNICATION_LOST = 5;

    public const AUTO_CALIBRATION_FAILED = 6;

    public const DOSER_CANNOT_DETECT_NUTRIENT = 7;

    public const DOSE_LIMIT_SKIPPED = 8;

    public const WATER_FLOW_LIMIT_EXCEED = 9;

    public const MEMORY_ERROR = 10;

    public const UNSTEADY_DOSING = 11;

    public const CONDUCTIVITY_SPIKE_NOT_DETECTED = 12;

    public const UNEXPECTED_PULSING = 13;

    public const FAILED_TO_MEET_DOSING_TARGET = 14;
}
