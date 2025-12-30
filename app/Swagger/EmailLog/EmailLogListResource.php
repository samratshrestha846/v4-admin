<?php

namespace App\Swagger\EmailLog;

use App\Swagger\Resources\PaginatedResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="EmailLogListResource",
 *     description="Email Log List Resource",
 *
 *     @OA\Xml(
 *         name="EmailLogListResource"
 *     )
 * )
 */
class EmailLogListResource extends PaginatedResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper",
     *     type="array",
     *
     *     @OA\Items(ref="#/components/schemas/EmailLogResource")
     * )
     */
    public array $body = [];
}
