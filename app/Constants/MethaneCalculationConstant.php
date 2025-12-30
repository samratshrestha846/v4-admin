<?php

namespace App\Constants;

/**
 * @MethaneCalculationConstant
 */
class MethaneCalculationConstant
{
    public const ENTERIC_METHANE_EMISSION_FACTOR = 'Enteric Methane Emission Factor';

    public const BASELINE_EMISSIONS = 'Baseline Emissions';

    public const PROJECT_EMISSION = 'Project Emission';

    public const FORMULAS = [
        self::ENTERIC_METHANE_EMISSION_FACTOR => 'Σ[EF * N * Days]',
        self::BASELINE_EMISSIONS => 'Σ[EF] * GWP/1000',
        self::PROJECT_EMISSION => 'Σ[EF] * [1-ERF] * [GWP/1000] + EFME',
    ];

    // Miscellaneous Values
    public const NO_OF_DAYS = 7;

    public const GWP_FACTOR = 27.2;

    public const SUPPLEMENT_ERF = 0.1;
}
