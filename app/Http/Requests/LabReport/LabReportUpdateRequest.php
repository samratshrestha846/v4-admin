<?php

namespace App\Http\Requests\LabReport;

use App\Constants\Status;
use App\Models\Concerns\ColumnConstants\LabReportColumnConstant;
use App\Models\Concerns\ColumnConstants\LabSampleColumnConstant;
use App\Models\LabReport;
use App\Models\LabSample;
use Illuminate\Validation\Validator;

/**
 * @OA\Schema(
 *     description="Lab Report Update Request model",
 *     title="Lab Report Update Request",
 *     schema="LabReportUpdateRequest",
 *
 *     @OA\Xml(
 *         name="LabReportUpdateRequest"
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
class LabReportUpdateRequest extends LabReportBaseRequest
{
    public function prepareForValidation(): void
    {
        parent::prepareForValidation();

        if ($this->route('id')) {
            LabReport::where(LabReportColumnConstant::STATUS, Status::STATUS_CREATED)->findOrFail($this->route('id'));
        }
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($this->input('lab_sample_ids')) {
                $labSamples = LabSample::whereIn('id', $this->input('lab_sample_ids'))->where(function ($query) {
                    $query->whereNull(LabSampleColumnConstant::LAB_REPORT_ID)
                        ->orWhere(LabSampleColumnConstant::LAB_REPORT_ID, $this->route('id'));
                })->count();

                if ($labSamples !== count($this->input('lab_sample_ids', []))) {
                    $validator->errors()->add('lab_sample_ids',
                        'Invalid Lab Samples provided.');
                }
            }
        });
    }

    public function authorize(): bool
    {
        return true;
    }
}
