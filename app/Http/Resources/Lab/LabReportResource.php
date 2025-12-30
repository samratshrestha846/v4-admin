<?php

namespace App\Http\Resources\Lab;

use App\Models\Concerns\ColumnConstants\LabReportColumnConstant;
use App\Models\Lab;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @LabReportResource
 *
 * @OA\Schema(
 *     schema="LabReportResource",
 *     title="Lab Report Resource",
 *     description="Schema defining attributes of a lab report resource.",
 *
 *     @OA\Property(
 *         property="id",
 *         type="integer",
 *         description="The unique identifier of the lab report.",
 *         example=1
 *     ),
 *     @OA\Property(
 *         property="summary",
 *         type="string",
 *         description="Summary of the lab report findings.",
 *         example="Summary"
 *     ),
 *     @OA\Property(
 *         property="recommendation",
 *         type="string",
 *         description="Recommendation based on the lab report analysis.",
 *         example="Recommendation"
 *     ),
 *     @OA\Property(
 *         property="status",
 *         type="string",
 *         description="Status of the lab report.",
 *         example="Status"
 *     ),
 *     @OA\Property(
 *         property="analysed_by",
 *         type="object",
 *         description="User who analyzed the lab report.",
 *         @OA\Property(
 *             property="id",
 *             type="integer",
 *             description="The unique identifier of the user.",
 *             example=1
 *         ),
 *         @OA\Property(
 *             property="name",
 *             type="string",
 *             description="The name of the user.",
 *             example="Name"
 *         ),
 *         @OA\Property(
 *             property="email",
 *             type="string",
 *             description="The email address of the user.",
 *             example="Email"
 *         )
 *     ),
 *     @OA\Property(
 *         property="published_by",
 *         type="object",
 *         description="User who published the lab report.",
 *         @OA\Property(
 *             property="id",
 *             type="integer",
 *             description="The unique identifier of the user.",
 *             example=1
 *         ),
 *         @OA\Property(
 *             property="name",
 *             type="string",
 *             description="The name of the user.",
 *             example="Name"
 *         ),
 *         @OA\Property(
 *             property="email",
 *             type="string",
 *             description="The email address of the user.",
 *             example="Email"
 *         ),
 *     ),
 *     @OA\Property(
 *         property="read_at",
 *         type="string",
 *         format="date-time",
 *         description="The date and time when the lab report was viewed for first time.",
 *         example="2020-01-01T00:00:00.000000Z"
 *     ),
 *          @OA\Property(
 *          property="read_by",
 *          type="object",
 *          description="User who published the lab report.",
 *          @OA\Property(
 *              property="id",
 *              type="integer",
 *              description="The unique identifier of the user.",
 *              example=1
 *          ),
 *          @OA\Property(
 *              property="name",
 *              type="string",
 *              description="The name of the user.",
 *              example="Name"
 *          ),
 *          @OA\Property(
 *              property="email",
 *              type="string",
 *              description="The email address of the user.",
 *              example="Email"
 *          ),
 *      ),
 *     @OA\Property(
 *         property="settings",
 *         type="object",
 *         description="Settings of the lab report.",
 *         @OA\Property(
 *             property="show_supplement",
 *             type="string",
 *             description="The key of the setting.",
 *             example="true"
 *         ),
 *         @OA\Property(
 *             property="show_comprehensive_report",
 *             type="string",
 *             description="The value of the setting.",
 *             example="false"
 *         ),
 *     )
 * )
 */
class LabReportResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            LabReportColumnConstant::SUMMARY => $this->resource->getAttribute(LabReportColumnConstant::SUMMARY),
            LabReportColumnConstant::RECOMMENDATION => $this->resource->getAttribute(LabReportColumnConstant::RECOMMENDATION),
            LabReportColumnConstant::STATUS => $this->resource->getAttribute(LabReportColumnConstant::STATUS),
            LabReportColumnConstant::ANALYSED_BY => $this->resource->getAttribute(LabReportColumnConstant::ANALYSED_BY),
            LabReportColumnConstant::PUBLISHED_BY => $this->resource->getAttribute(LabReportColumnConstant::PUBLISHED_BY),
            LabReportColumnConstant::READ_BY => $this->resource->getAttribute(LabReportColumnConstant::READ_BY),
            LabReportColumnConstant::READ_AT => $this->resource->getAttribute(LabReportColumnConstant::READ_AT),
            LabReportColumnConstant::CUSTOMER_PROPERTY_ID => $this->resource->getAttribute(LabReportColumnConstant::CUSTOMER_PROPERTY_ID),
            LabReportColumnConstant::CUSTOMER_ID => $this->resource->getAttribute(LabReportColumnConstant::CUSTOMER_ID),
            LabReportColumnConstant::CUSTOMER_SNAPSHOT => $this->resource->getAttribute(LabReportColumnConstant::CUSTOMER_SNAPSHOT),
            LabReportColumnConstant::NO_OF_SAMPLE_RECEIVED => $this->resource->getAttribute(LabReportColumnConstant::NO_OF_SAMPLE_RECEIVED),
            LabReportColumnConstant::NO_OF_SAMPLE_ANALYSED => $this->resource->getAttribute(LabReportColumnConstant::NO_OF_SAMPLE_ANALYSED),
            LabReportColumnConstant::REPORT_DATE => $this->resource->getAttribute(LabReportColumnConstant::REPORT_DATE),
            LabReportColumnConstant::JOB_REFERENCE => $this->resource->getAttribute(LabReportColumnConstant::JOB_REFERENCE),
            LabReportColumnConstant::JOB_DESCRIPTION => $this->resource->getAttribute(LabReportColumnConstant::JOB_DESCRIPTION),
            LabReportColumnConstant::SAMPLE_CONDITION => $this->resource->getAttribute(LabReportColumnConstant::SAMPLE_CONDITION),
            LabReportColumnConstant::SETTINGS => $this->resource->getAttribute(LabReportColumnConstant::SETTINGS),
            'customer_property' => $this->whenLoaded('customerProperty'),
            'created_at' => $this->resource->getAttribute('created_at'),
            'lab_samples' => $this->whenLoaded('labSamples'),
        ];
    }
}
