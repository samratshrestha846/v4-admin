<?php

declare(strict_types=1);

namespace App\Http\Requests\NutrientCalculator\DoseRate;

class DoseRateCalculatorDTO
{
    public function __construct(
        public int $supplementId,
        public int $targetDose,
        public int $waterIntake = 30,
    ) {}
}
