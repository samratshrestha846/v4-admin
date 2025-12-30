<?php

namespace App\Swagger\StockType;

use App\Swagger\Resources\ListResource;

/**
 * @OA\Schema(
 *     title="StockTypeResources",
 *     description="Stock Type List Resource model",
 *     schema="StockTypeResources",
 * )
 */
class StockTypeListResource extends ListResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \App\Http\Resources\Device\StockTypeResource[]
     */
    protected array $data = [];
}
