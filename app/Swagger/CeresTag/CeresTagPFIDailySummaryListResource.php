<?php

namespace App\Swagger\CeresTag;

use App\Swagger\Resources\ListResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     title="CeresTagPFIDailySummaryListResource",
 *     description="CeresTagPFIDailySummaryListResource List Resource model",
 *
 *     @OA\Xml(
 *         name="CeresTagPFIDailySummaryListResource"
 *     )
 * )
 */
class CeresTagPFIDailySummaryListResource extends ListResource
{
    /**
     * @OA\Property(
     *     title="Body",
     *     description="Body wrapper"
     * )
     *
     * @var \App\Http\Resources\CeresTag\CeresTagPFIDailySummaryResource[]
     */
    public array $body = [];
}
