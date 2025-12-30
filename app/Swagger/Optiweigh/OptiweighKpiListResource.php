<?php

namespace App\Swagger\Optiweigh;

use App\Swagger\Resources\ListResource;

/**
 *  @OA\Schema(
 *      title="OptiweighKpiListResource",
 *     description="Optiweigh List Resource model",
 *
 *     @OA\Xml(
 *     name="OptiweighKpiListResource"
 *    ),
 *  ),
 */
class OptiweighKpiListResource extends ListResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \App\Http\Resources\Optiweigh\OptiweighKpisResource[]
     */
    public array $data = [];
}
