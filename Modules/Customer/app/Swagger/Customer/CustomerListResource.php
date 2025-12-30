<?php

namespace Modules\Customer\Swagger\Customer;

use App\Swagger\Resources\PaginatedResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="CustomerResource",
 *     description="Customer List Resource model",
 *
 *     @OA\Xml(
 *         name="CustomerResource"
 *     )
 * )
 */
class CustomerListResource extends PaginatedResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \Modules\Customer\Http\Responses\Customer\CustomerResource[]
     */
    public array $data = [];
}
