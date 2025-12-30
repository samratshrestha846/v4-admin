<?php

namespace Modules\Customer\Swagger\Customer;

use App\Swagger\Resources\ListResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="CustomerShortResource",
 *     description="Customer Short Resource model",
 *
 *     @OA\Xml(
 *         name="CustomerShortResource"
 *     )
 * )
 */
class CustomerShortResource extends ListResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \Modules\Customer\Http\Responses\Customer\CustomerShortResource[]
     */
    public array $data = [];
}
