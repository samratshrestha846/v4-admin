<?php

namespace App\Swagger\Resources;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="ListResource",
 *     description="ListResource model",
 *
 *     @OA\Xml(
 *         name="ListResource"
 *     )
 * )
 */
class ListResource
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
}
