<?php

namespace App\Repositories\NutrientCalculator;

use App\Http\Requests\NutrientCalculator\DoseRate\DoseRateCalculatorDTO;
use App\Http\Requests\NutrientCalculator\NutrientCalculatorRequestDTO;

/**
 * @NutrientCalculatorInterface
 */
interface NutrientCalculatorInterface
{
    public function index(NutrientCalculatorRequestDTO $requestDTO): array;

    public function calculateDoseRate(DoseRateCalculatorDTO $requestDTO): array;
}
