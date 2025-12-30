<?php

namespace App\Swagger\Models\Common;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="ValidationErrorItem",
 *     description="Validation Error Item model",
 *
 *     @OA\Xml(
 *         name="Forbidden"
 *     )
 * )
 */
class ValidationItemError
{
    /**
     * @OA\Property(
     *     title="column_name",
     *     description="column_name",
     *     type="array",
     *     items=@OA\Items(type="string")
     * )
     */
    protected array $column_name = [];
}
