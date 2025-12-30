<?php

declare(strict_types=1);

namespace App\Http\Requests\NutrientCalculator;

class NutrientCalculatorRequestDTO
{
    public function __construct(
        public int $supplementId,
        public string $targetMineral,
        public float $targetMineralAmount,
        public float $waterIntake,
        public ?float $price = 0,
    ) {}
}
