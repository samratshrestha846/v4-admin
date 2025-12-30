<?php

namespace App\Swagger\Resources;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="PaginatedResource",
 *     description="PaginatedResource model",
 *
 *     @OA\Xml(
 *         name="PaginatedResource"
 *     )
 * )
 */
class PaginatedResource
{
    /**
     * @OA\Property(
     *     title="status",
     *     description="status",
     *     format="string",
     *     example="ok"
     * )
     */
    protected string $status = 'Ok';

    /**
     * @OA\Property(
     *     title="message",
     *     description="message",
     *     format="string",
     *     example="Items listed successfully"
     * )
     */
    protected string $message = 'Message';

    /**
     * @OA\Property(
     *     title="meta_data",
     *     description="Meta data wrapper"
     * )
     *
     * @var \App\Swagger\Models\Common\MetaData[]
     */
    protected array $meta_data = [];
}
