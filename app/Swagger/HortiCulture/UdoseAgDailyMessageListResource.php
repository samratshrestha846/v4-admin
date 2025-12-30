<?php

namespace App\Swagger\HortiCulture;

use App\Swagger\Resources\PaginatedResource;

/**
 * @OA\Schema(
 *     title="UdoseAgDailyMessageListResource",
 *     description="UdoseAg Daily Message List Resource model",
 *
 *     @OA\Xml(
 *         name="UdoseAgDailyMessageListResource"
 *     )
 * )
 */
class UdoseAgDailyMessageListResource extends PaginatedResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \App\Http\Resources\HortiCulture\UdoseAgDailyMessageResource[]
     */
    public array $data = [];
}
