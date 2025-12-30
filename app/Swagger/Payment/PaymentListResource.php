<?php

namespace App\Swagger\Payment;

use App\Swagger\Resources\PaginatedResource;

/**
 * @OA\Schema(
 *     title="PaymentListResource",
 *     description="Payment List Resource model",
 *
 *     @OA\Xml(
 *     name="PaymentListResource"
 *   )
 * )
 */
class PaymentListResource extends PaginatedResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \App\Http\Resources\Payment\PaymentResource[]
     */
    public array $data = [];
}
