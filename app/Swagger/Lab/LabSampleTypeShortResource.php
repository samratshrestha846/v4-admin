<?php

namespace App\Swagger\Lab;

use App\Swagger\Resources\ListResource;

/**
 * @OA\Schema(
 *     title="LabSampleTypeShortResource",
 *     description="Lab Sample Type Short Resource model",
 *
 *     @OA\Xml(
 *         name="LabSampleTypeShortResource"
 *     )
 * )
 */
class LabSampleTypeShortResource extends ListResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \App\Http\Resources\Lab\LabSampleTypeShortResource[]
     */
    public array $data = [];
}
