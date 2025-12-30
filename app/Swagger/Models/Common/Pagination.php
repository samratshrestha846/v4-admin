<?php

namespace App\Swagger\Models\Common;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="Pagination",
 *     description="Pagination model",
 *
 *     @OA\Xml(
 *         name="Pagination"
 *     )
 * )
 */
class Pagination
{
    /**
     * @OA\Property(
     *     title="total",
     *     description="total",
     *     format="int64",
     *     example=100
     * )
     *
     * @var int
     */
    private $total;

    /**
     * @OA\Property(
     *     title="per_page",
     *     description="per_page",
     *     format="int64",
     *     example=10
     * )
     *
     * @var int
     */
    private $per_page;

    /**
     * @OA\Property(
     *     title="last_page",
     *     description="last_page",
     *     format="int64",
     *     example=10
     * )
     *
     * @var int
     */
    private $last_page;

    /**
     * @OA\Property(
     *     title="current_page",
     *     description="current_page",
     *     format="int64",
     *     example=1
     * )
     *
     * @var int
     */
    private $current_page;

    /**
     * @OA\Property(
     *     title="current_page",
     *     description="current_page",
     *     format="int64",
     *     example=1
     * )
     *
     * @var int
     */
    private $from;

    /**
     * @OA\Property(
     *     title="to",
     *     description="to",
     *     format="int64",
     *     example=1
     * )
     *
     * @var int
     */
    private $to;
}
