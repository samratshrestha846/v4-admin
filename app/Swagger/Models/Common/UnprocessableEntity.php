<?php

namespace App\Swagger\Models\Common;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="UnprocessableEntity",
 *     description="Response of unprocessable entity",
 *
 *     @OA\Xml(
 *         name="UnprocessableEntity"
 *     )
 * )
 */
class UnprocessableEntity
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
     *     example="You have provided invalid data.Please correct as per prompt and resubmit the request"
     * )
     */
    protected string $message = 'message';

    /**
     * @OA\Property(
     *     title="code",
     *     description="code",
     *     format="int",
     *     example="422"
     * )
     */
    protected int $code = 422;

    /**
     * @OA\Property(
     *     title="code_context",
     *     description="code_context",
     *     format="string",
     *     example="422 invalid data provided"
     * )
     */
    protected string $code_context = '422 Invalid data provided';

    /**
     * @OA\Property(
     *     title="errors",
     *     description="errors",
     * )
     */
    protected \App\Swagger\Models\Common\ValidationItemError $errors;
}
