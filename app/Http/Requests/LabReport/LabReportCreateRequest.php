<?php

namespace App\Http\Requests\LabReport;

use App\Constants\DBTables;
use App\Models\Concerns\ColumnConstants\LabSampleColumnConstant;
use Illuminate\Validation\Rule;

/**
 * @OA\Schema(
 *     description="Lab Report Create Request model",
 *     title="Lab Report Create Request",
 *     schema="LabReportCreateRequest",
 *
 *     @OA\Xml(
 *         name="LabReportCreateRequest"
 *     ),
 *
 *     @OA\Property(
 *         property="lab_sample_ids",
 *         type="array",
 *         description="List of Lab Sample IDs",
 *
 *         @OA\Items(type="integer"),
 *         example="[1, 2, 3]"
 *     ),
 *
 *     @OA\Property(
 *         property="no_of_sample_received",
 *         type="integer",
 *         description="Number of samples received",
 *         example=10
 *    ),
 *      @OA\Property(
 *          property="job_description",
 *          type="integer",
 *          description="Job Description",
 *          example=10
 *     ),
 *          @OA\Property(
 *          property="sample_condition",
 *          type="integer",
 *          description="Sample Condition",
 *          example=10
 *     ),
 *          @OA\Property(
 *          property="customer_property_id",
 *          type="integer",
 *          description="Customer Property ID",
 *          example=10
 *     ),
 *      @OA\Property(
 *          property="settings",
 *          type="object",
 *          description="Settings",
 *          @OA\Property(
 *              property="show_supplement",
 *              type="boolean",
 *              description="Show Supplement",
 *              example="true"
 *          ),
 *          @OA\Property(
 *              property="show_comprehensive_report",
 *              type="boolean",
 *              description="Show Comprehensive Report",
 *              example="false"
 *          )
 *     )
 * )
 */
class LabReportCreateRequest extends LabReportBaseRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'lab_sample_ids.*' => ['integer', Rule::exists(DBTables::LAB_SAMPLES, 'id')->whereNull(LabSampleColumnConstant::LAB_REPORT_ID)],
        ]);
    }

    public function authorize(): bool
    {
        return true;
    }
}
