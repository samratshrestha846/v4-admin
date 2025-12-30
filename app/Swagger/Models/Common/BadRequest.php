<?php

namespace App\Swagger\Models\Common;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="BadRequest",
 *     description="BadRequest model",
 *
 *     @OA\Xml(
 *         name="BadRequest"
 *     )
 * )
 */
class BadRequest
{
    /**
     * @OA\Property(
     *     title="status",
     *     description="status",
     *     format="string",
     *     example="error"
     * )
     */
    protected string $status = 'error';

    /**
     * @OA\Property(
     *     title="message",
     *     description="message",
     *     format="string",
     *     example="400 Bad Reuest"
     * )
     */
    protected string $message = 'message';

    /**
     * @OA\Property(
     *     title="code",
     *     description="code",
     *     format="int",
     *     example="403"
     * )
     */
    protected int $code = 403;

    /**
     * @OA\Property(
     *     title="code_context",
     *     description="code_context",
     *     format="string",
     *     example="400 Bad Request"
     * )
     */
    protected string $code_context = '400 Bad Request';
}
