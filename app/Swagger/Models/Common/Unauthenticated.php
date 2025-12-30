<?php

namespace App\Swagger\Models\Common;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="Unauthenticated",
 *     description="Unauthenticated model",
 *
 *     @OA\Xml(
 *         name="Unauthenticated"
 *     )
 * )
 */
class Unauthenticated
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
     *     example="You are not logged in. Please login first."
     * )
     */
    protected string $message = 'message';

    /**
     * @OA\Property(
     *     title="code",
     *     description="code",
     *     format="int",
     *     example="401"
     * )
     */
    protected int $code = 401;

    /**
     * @OA\Property(
     *     title="code_context",
     *     description="code_context",
     *     format="string",
     *     example="401 Unathenticated"
     * )
     */
    protected string $code_context = '401 Unauthenticated';
}
