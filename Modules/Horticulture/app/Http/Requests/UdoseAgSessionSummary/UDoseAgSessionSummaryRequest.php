<?php

namespace Modules\Horticulture\Http\Requests\UdoseAgSessionSummary;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Customer\Models\CustomerProperty;
use Modules\Horticulture\Models\Block;
use Modules\Horticulture\Models\Concerns\ColumnConstants\BlockColumnConstant;
use Modules\Horticulture\Models\Concerns\ColumnConstants\PaddockColumnConstant;
use Modules\Horticulture\Models\Concerns\ColumnConstants\SubBlockColumnConstant;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgSessionSummaryColumnConstant;
use Modules\Horticulture\Models\Fertilizer;
use Modules\Horticulture\Models\Paddock;
use Modules\Horticulture\Models\SubBlock;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema (
 *     description="UDose Ag Session Summary Request",
 *     title="UDose Ag Session Summary Request",
 *     schema="UDoseAgSessionSummaryRequest",
 *
 *     @OA\Xml (
 *         name="UDoseAgSessionSummaryRequest"
 *     ),
 *
 *     @OA\Property (
 *         property=Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgSessionSummaryColumnConstant::FERTILIZER_ID,
 *         type="integer",
 *         example=1
 *     ),
 *     @OA\Property (
 *         property=Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgSessionSummaryColumnConstant::CUSTOMER_PROPERTY_ID,
 *         type="integer",
 *         example=1
 *     ),
 *     @OA\Property (
 *         property=Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgSessionSummaryColumnConstant::PADDOCK_ID,
 *         type="integer",
 *         example=1
 *     ),
 *     @OA\Property (
 *         property=Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgSessionSummaryColumnConstant::BLOCK_ID,
 *         type="integer",
 *         example=1
 *     ),
 *     @OA\Property (
 *         property=Modules\Horticulture\Models\Concerns\ColumnConstants\UdoseAgSessionSummaryColumnConstant::SUB_BLOCK_ID,
 *         type="integer",
 *         example=1
 *     )
 * )
 */
class UDoseAgSessionSummaryRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            UdoseAgSessionSummaryColumnConstant::FERTILIZER_ID => [
                'required', 'integer', Rule::exists(Fertilizer::class, 'id'),
            ],
            UdoseAgSessionSummaryColumnConstant::CUSTOMER_PROPERTY_ID => [
                'required', 'integer', Rule::exists(CustomerProperty::class, 'id'),
            ],
            UdoseAgSessionSummaryColumnConstant::PADDOCK_ID => [
                'required', 'integer', Rule::exists(Paddock::class, 'id')
                    ->where(PaddockColumnConstant::CUSTOMER_PROPERTY_ID, $this->input('customer_property_id')),
            ],
            UdoseAgSessionSummaryColumnConstant::BLOCK_ID => [
                'nullable', 'integer',
                Rule::exists(Block::class, 'id')
                    ->where(BlockColumnConstant::PADDOCK_ID, $this->input('paddock_id')),
            ],
            UdoseAgSessionSummaryColumnConstant::SUB_BLOCK_ID => [
                'nullable', 'integer',
                Rule::exists(SubBlock::class, 'id')
                    ->where(SubBlockColumnConstant::BLOCK_ID, $this->input('block_id')),
            ],
        ];
    }
}
