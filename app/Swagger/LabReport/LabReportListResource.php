<?php

namespace App\Swagger\LabReport;

use App\Swagger\Resources\ListResource;

/**
 * @OA\Schema(
 *     title="LabReportListResource",
 *     description="Lab Report List Resource model",
 *
 *     @OA\Xml(
 *         name="LabReportListResource"
 *     )
 * )
 */
class LabReportListResource extends ListResource
{
    /**
     * @OA\Property(
     *     title="Data",
     *     description="Data wrapper"
     * )
     *
     * @var \App\Http\Resources\Lab\LabReportResource[]
     */
    public array $data = [];
}
