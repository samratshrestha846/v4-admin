<?php

declare(strict_types=1);

namespace Modules\Site\Http\Requests;

use App\Constants\ServiceTypeConstants;
use App\Constants\Status;
use App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Customer\Models\CustomerProperty;
use OpenApi\Annotations as OA;

/**
 * @SiteCreateRequest
 */

/**
 * @OA\Schema (
 *      description="Site Request",
 *      title="Site Request",
 *      schema="SiteCreateRequest",
 *
 *      @OA\Xml(
 *          name="SiteCreateRequest"
 *      ),
 *
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::CUSTOMER_PROPERTY_ID, type="int", format="int64" ),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::NAME, type="string",  example="Brunnet"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::STATUS, type="int", format="int64" ),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::CREDIT_TYPE, type="string", example="fsm"),
 * )
 */
class SiteCreateRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            SiteColumnConstant::NAME => 'required|string|max:100',
            SiteColumnConstant::CUSTOMER_PROPERTY_ID => ['required', Rule::exists(CustomerProperty::class, 'id')],
            SiteColumnConstant::STATUS => ['required', Rule::in([Status::ACTIVE, Status::INACTIVE, Status::IDLE])],
            SiteColumnConstant::CREDIT_TYPE => ['required',
                Rule::in([
                    ServiceTypeConstants::FULL_SERVICE_MODEL_SLUG,
                    ServiceTypeConstants::RESEARCH_AND_DEVELOPMENT_SLUG,
                    ServiceTypeConstants::BUSINESS_CLASSIC_SLUG,
                    ServiceTypeConstants::PROOF_OF_CONCEPT_SLUG,
                    ServiceTypeConstants::RENTAL_SLUG,
                ]),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_property_id.exists' => 'Selected customer property is invalid',
        ];
    }
}
