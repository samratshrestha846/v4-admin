<?php

namespace App\Repositories\NutrientCalculator;

use App\Http\Requests\NutrientCalculator\DoseRate\DoseRateCalculatorDTO;
use App\Http\Requests\NutrientCalculator\NutrientCalculatorRequestDTO;
use App\Models\Supplement;

/**
 * @NutrientCalculatorRepository
 */
class NutrientCalculatorRepository implements NutrientCalculatorInterface
{
    public function index(NutrientCalculatorRequestDTO $requestDTO): array
    {
        $supplement = $this->getSupplement($requestDTO->supplementId);
        $concentration = $supplement->standard_concentration;
        $targetMineralValue = $supplement->nutrition->{$requestDTO->targetMineral};

        $doseRate = $this->calculateNutritionalCost(
            targetMineralAmount: $requestDTO->targetMineralAmount,
            targetMineralValue: $targetMineralValue);

        $nutrientInGrams = $this->calculateNutrientInGrams(
            doseRate: $doseRate,
            concentration: $concentration);

        $costPerHeadPerDay = $this->calculateCostPerHeadPerDay(doseRate: $doseRate, price: $requestDTO->price);
        $nutritionBreakdowns = $this->generateNutritionBreakdowns(
            nutrition: (array) $supplement->nutrition,
            doseRate: $doseRate);

        return [
            'supplementName' => $supplement->name,
            'supplementIntake' => round($doseRate, 2),
            'costPerHeadPerDay' => $costPerHeadPerDay,
            'totalNutrientInGrams' => $nutrientInGrams,
            'waterIntake' => $requestDTO->waterIntake,
            'doseRate' => round($doseRate),
            'triggerPoint' => $requestDTO->waterIntake,
            'concentration' => $concentration,
            'breakdowns' => $nutritionBreakdowns,
        ];
    }

    private function getSupplement(int $supplementId): Supplement
    {
        return Supplement::findOrFail($supplementId);
    }

    private function calculateNutritionalCost(float $targetMineralAmount, float $targetMineralValue): float
    {
        return $targetMineralAmount / $targetMineralValue;
    }

    private function calculateNutrientInGrams(float $doseRate, float $concentration): float
    {
        return round(($concentration / 100) * $doseRate, 2);
    }

    private function calculateCostPerHeadPerDay(float $doseRate, float $price): float
    {
        return round(($doseRate / 1000) * $price, 2);
    }

    private function generateNutritionBreakdowns(array $nutrition, float $doseRate): array
    {
        return array_map(callback: static function ($item) use ($doseRate): float {
            return round($item * $doseRate, 3);
        }, array: $nutrition);
    }

    public function calculateDoseRate(DoseRateCalculatorDTO $requestDTO): array
    {
        $supplement = $this->getSupplement($requestDTO->supplementId);
        $concentration = $supplement->standard_concentration;

        $actualNutrientConsumption = ($requestDTO->targetDose * $requestDTO->waterIntake) / 30;

        $nutrientInGrams = $this->calculateNutrientInGrams(
            doseRate: $actualNutrientConsumption,
            concentration: $concentration);

        $nutritionBreakdowns = $this->generateNutritionBreakdowns(
            nutrition: (array) $supplement->nutrition,
            doseRate: $actualNutrientConsumption);

        return [
            'supplement_name' => $supplement->name,
            'concentration' => $concentration,
            'supplement_intake_in_ml' => $actualNutrientConsumption, // in ml
            'total_nutrients_in_g' => $nutrientInGrams, // in gram
            'breakdowns' => $nutritionBreakdowns,
            'trigger_point_in_l' => $requestDTO->waterIntake, // in L
        ];
    }
}
