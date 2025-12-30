<?php

namespace App\Http\Requests\CeresTag\PFIDailySummary;

use App\Models\Concerns\ColumnConstants\CeresTag\CeresTagPFIDailySummaryColumnConstant;
use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema (
 *      description="CeresTagPFIDailySummaryRequest model",
 *      title="CeresTagPFIDailySummaryRequest model",
 *      schema="CeresTagPFIDailySummaryRequest",
 *
 *      @OA\Xml(
 *          name="CeresTagPFIDailySummaryRequest"
 *      ),
 *
 *      @OA\Property(property=\App\Models\Concerns\ColumnConstants\CeresTag\CeresTagPFIDailySummaryColumnConstant::ESN, type="string", example="0-8897897"),
 *      @OA\Property(property="observationDateUTC", type="string", format="date"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\CeresTag\CeresTagPFIDailySummaryColumnConstant::DATA, type="array", items=@OA\Items(type="number")),
 *
 * )
 */
class CeresTagPFIDailySummaryRequest extends FormRequest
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
            CeresTagPFIDailySummaryColumnConstant::ESN => [
                'required',
                'string',
            ],
            'observationDateUTC' => [
                'required',
            ],
            CeresTagPFIDailySummaryColumnConstant::DATA => [
                'required',
            ],
        ];
    }

    protected function prepareForValidation(): void {}
}
