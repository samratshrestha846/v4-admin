<?php

namespace App\Swagger\LabSample;

use App\Swagger\Resources\PaginatedResource;

/**
 * @OA\Schema(
 *     title="LabSampleListResource",
 *     description="Lab Sample List Resource model",
 *     schema="LabSampleListResource",
 *
 *     @OA\Xml(
 *     name="LabSampleListResource"
 *  )
 * )
 */
class LabSampleListResource extends PaginatedResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \App\Http\Resources\Lab\LabSampleResource[]
     */
    public array $data = [];
}
