<?php

namespace App\Services\RequestServices;

use App\Http\Requests\Product\ProductRequestDTO;
use App\Http\Requests\Product\ProductResponseDTO;

class ProductService
{
    public function getProducts(): array
    {
        $products = config('static-data.products.price');

        if (! ($products)) {
            return [];
        }

        return array_map(function ($products) {
            return [
                'label' => $products['product_qty'],
                'value' => $products['name'],
            ];
        }, $products);
    }

    public function calculateFeedAnalysis(ProductRequestDTO $requestDTO): ProductResponseDTO
    {
        $actualNutrientConsumption = $this->calcNutrientConsumptionPerHead($requestDTO->dosingRate, $requestDTO->waterConsumption);
        $nutrientConsumptionPerHeadPerMonth = $this->calcNutrientConsumptionPerMonth($actualNutrientConsumption);
        $nutrientConsumptionPerMonth = $this->calcNutrientConsumptionPerMonthForAllHeads($nutrientConsumptionPerHeadPerMonth, $requestDTO->headCount);
        $productDetails = $this->getProductDetails($requestDTO->product);

        $quantityInBulkers = $this->calculateQuantityInBulkers($nutrientConsumptionPerMonth, $productDetails['qty_for_1000L']);
        $costPerMonth = $this->calculateCostPerMonth($quantityInBulkers, $productDetails['retail_price']);
        $costPerDayPerHead = $this->calculateCostPerDayPerHead($costPerMonth, $requestDTO->headCount);
        $feedAnalysis = $this->calcFeedAnalysis($actualNutrientConsumption, $productDetails['product_name']);

        return new ProductResponseDTO(
            productName: $productDetails['product_qty'],
            actualNutrientConsumption: $actualNutrientConsumption,
            nutrientConsumptionPerHeadPerMonth: $nutrientConsumptionPerHeadPerMonth,
            nutrientConsumptionPerMonth: $nutrientConsumptionPerMonth,
            quantityInBulkers: $quantityInBulkers,
            priceInBulkers: $productDetails['retail_price'],
            costPerMonth: $costPerMonth,
            costPerDayPerHead: $costPerDayPerHead,
            feedAnalysis: $feedAnalysis
        );
    }

    protected function getProductDetails(string $product): array
    {
        $productCollection = collect(config('static-data.products.price'))->firstWhere('name', $product);

        return [
            'product_qty' => $productCollection['product_qty'] ?? '',
            'qty_for_1000L' => $productCollection['qty_for_1000L'] ?? 0,
            'retail_price' => $productCollection['retail_price'] ?? 0,
            'product_name' => $productCollection['product_name'] ?? '',
        ];
    }

    protected function calcNutrientConsumptionPerHead(int $dosingRate, int $waterConsumption): float
    {
        return roundTwo(($dosingRate * $waterConsumption) / 30);
    }

    protected function calcNutrientConsumptionPerMonth(float $actualNutrientConsumption): float
    {
        return roundTwo($actualNutrientConsumption * 30 / 1000);
    }

    protected function calcNutrientConsumptionPerMonthForAllHeads(float $nutrientConsumptionPerHeadPerMonth, int $headCount): float
    {
        return roundTwo($nutrientConsumptionPerHeadPerMonth * $headCount);
    }

    protected function calculateQuantityInBulkers(float $nutrientConsumptionPerMonth, float $qtyFor1000L): float
    {
        return roundTwo(($nutrientConsumptionPerMonth / 1000) * $qtyFor1000L);
    }

    protected function calculateCostPerMonth(float $quantityInBulkers, float $priceInBulkers): float
    {
        return roundTwo($quantityInBulkers * $priceInBulkers);
    }

    protected function calculateCostPerDayPerHead(float $costPerMonth, int $headCount): float
    {
        return roundTwo($costPerMonth / $headCount / 30);
    }

    protected function calcFeedAnalysis(float $actualNutrientConsumption, string $productName): array
    {
        $productNutrients = config('static-data.products.products')[$productName] ?? [];

        return array_map(function ($value) use ($actualNutrientConsumption) {
            return round($value * $actualNutrientConsumption, 4);
        }, $productNutrients);
    }
}
