<?php

namespace App\Swagger\Models\Common;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="Forbidden",
 *     description="Forbidden model",
 *
 *     @OA\Xml(
 *         name="Forbidden"
 *     )
 * )
 */
class Forbidden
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
     *     example="Either this content doesnot exists or you do not have enough priviledges"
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
     *     example="403 Forbidden"
     * )
     */
    protected string $code_context = '403 Forbidden';
}
