<?php

namespace App\Http\Requests\Product;

class ProductRequestDTO
{
    public function __construct(
        public int $dosingRate,
        public int $waterConsumption,
        public int $headCount,
        public string $product) {}
}
