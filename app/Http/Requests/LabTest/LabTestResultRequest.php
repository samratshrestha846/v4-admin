<?php

namespace App\Http\Requests\LabTest;

use App\Models\Concerns\ColumnConstants\LabTestResultColumnConstant;
use App\Models\LabSample;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Auth\Models\User;

/**
 * @OA\Schema (
 *      description="Lab Test Result Model",
 *      title="Lab Test Result",
 *      schema="LabTestResult",
 *
 *      @OA\Xml(
 *          name="LabTestResult"
 *      ),
 *
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\LabTestResultColumnConstant::LAB_SAMPLE_ID, type="number"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\LabTestResultColumnConstant::ANALYSED_BY, type="number"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\LabTestResultColumnConstant::ANALYSED_DATE_TIME, type="string"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\LabTestResultColumnConstant::RESULTS, type="array",
 *
 *     @OA\Items(
 *
 *          @OA\Property(property="key", type="string", description="Key", example="freshness_score"),
 *          @OA\Property(property="name", type="string", description="Name", example="Freshness Score"),
 *          @OA\Property(property="unit", type="string", description="Unit", example="mg/L"),
 *          @OA\Property(property="result", type="number", description="Result", example=0.5),
 *          ),
 *     ),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\LabTestResultColumnConstant::COMMENTS, type="string"),
 * )
 * )
 */
class LabTestResultRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            LabTestResultColumnConstant::LAB_SAMPLE_ID => ['required', Rule::exists(LabSample::class, 'id')],
            LabTestResultColumnConstant::ANALYSED_BY => ['required', Rule::exists(User::class, 'id')],
            LabTestResultColumnConstant::ANALYSED_DATE_TIME => 'required|date_format:Y-m-d H:i:s|date',
            LabTestResultColumnConstant::RESULTS => 'required|array',
            LabTestResultColumnConstant::COMMENTS => 'nullable',
        ];
    }
}
