<?php

namespace App\Swagger\Models\Common;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="NotFound",
 *     description="NotFound model",
 *
 *     @OA\Xml(
 *         name="NotFound"
 *     )
 * )
 */
class NotFound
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
     *     example="404 Page not found"
     * )
     */
    protected string $message = 'message';

    /**
     * @OA\Property(
     *     title="code",
     *     description="code",
     *     format="int",
     *     example="404"
     * )
     */
    protected int $code = 404;

    /**
     * @OA\Property(
     *     title="code_context",
     *     description="code_context",
     *     format="string",
     *     example="404 Not Found"
     * )
     */
    protected string $code_context = '404 Not Found';
}
