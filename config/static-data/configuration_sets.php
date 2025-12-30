<?php

use App\Constants\AnimalConstants;
use App\Constants\CarbonProjectTypeConstants;
use App\Constants\ConfigurationSetConstants;
use App\Constants\ProductionPhaseConstants;
use Illuminate\Support\Str;

return [
    [
        'name' => ConfigurationSetConstants::RAINFALL,
        'key' => Str::slug(ConfigurationSetConstants::RAINFALL),
        'options' => ConfigurationSetConstants::RAINFALL_STATUS_OPTIONS,
    ],
    [
        'name' => ConfigurationSetConstants::LIVESTOCK_TYPE,
        'key' => Str::slug(ConfigurationSetConstants::LIVESTOCK_TYPE),
        'options' => AnimalConstants::ANIMAL_TYPE_OPTIONS,
    ],
    [
        'name' => ConfigurationSetConstants::AE_TO_DSE_EQUIVALENT,
        'key' => Str::slug(ConfigurationSetConstants::AE_TO_DSE_EQUIVALENT),
        'options' => null,
    ],
    [
        'name' => ConfigurationSetConstants::CARBON_CREDIT_CALCULATION,
        'key' => Str::slug(ConfigurationSetConstants::CARBON_CREDIT_CALCULATION),
        'options' => ConfigurationSetConstants::CARBON_CREDIT_OPTIONS,
    ],
    [
        'name' => ConfigurationSetConstants::CARBON_PROJECT_TYPE,
        'key' => Str::slug(ConfigurationSetConstants::CARBON_PROJECT_TYPE),
        'options' => CarbonProjectTypeConstants::CARBON_PROJECT_TYPE_OPTIONS,
    ],
    [
        'name' => ConfigurationSetConstants::PRODUCTION_PHASE,
        'key' => Str::slug(ConfigurationSetConstants::PRODUCTION_PHASE),
        'options' => ProductionPhaseConstants::PRODUCTION_PHASE_OPTIONS,
    ],
];
