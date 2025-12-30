<?php

namespace App\Http\Requests\Product;

class ProductResponseDTO
{
    public string $productName;

    public float $actualNutrientConsumption;

    public float $nutrientConsumptionPerHeadPerMonth;

    public float $nutrientConsumptionPerMonth;

    public float $quantityInBulkers;

    public float $priceInBulkers;

    public float $costPerMonth;

    public float $costPerDayPerHead;

    public array $feedAnalysis;

    public function __construct(
        string $productName,
        float $actualNutrientConsumption,
        float $nutrientConsumptionPerHeadPerMonth,
        float $nutrientConsumptionPerMonth,
        float $quantityInBulkers,
        float $priceInBulkers,
        float $costPerMonth,
        float $costPerDayPerHead,
        array $feedAnalysis
    ) {
        $this->productName = $productName;
        $this->actualNutrientConsumption = $actualNutrientConsumption;
        $this->nutrientConsumptionPerHeadPerMonth = $nutrientConsumptionPerHeadPerMonth;
        $this->nutrientConsumptionPerMonth = $nutrientConsumptionPerMonth;
        $this->quantityInBulkers = $quantityInBulkers;
        $this->priceInBulkers = $priceInBulkers;
        $this->costPerMonth = $costPerMonth;
        $this->costPerDayPerHead = $costPerDayPerHead;
        $this->feedAnalysis = $feedAnalysis;
    }
}
