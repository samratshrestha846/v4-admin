<?php

declare(strict_types=1);

namespace Modules\Site\Http\Requests;

use App\Constants\Constants;
use App\Constants\ServiceTypeConstants;
use App\Constants\Status;
use App\Models\Site;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Customer\Models\CustomerProperty;
use Modules\Device\Models\Device;
use OpenApi\Annotations as OA;

/**
 * @SiteUpdateRequest
 */

/**
 * @OA\Schema (
 *      description="Site Update Request",
 *      title="Site Update Request",
 *      schema="SiteUpdateRequest",
 *
 *      @OA\Xml(
 *          name="SiteUpdateRequest"
 *      ),
 *
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::DEVICE_ID, type="int",  format="int64"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::CUSTOMER_PROPERTY_ID, type="int", format="int64" ),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::NAME, type="string",  example="Brunnet"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::CREDIT_UNTIL, type="string", format="date"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::CREDIT_TYPE, type="string"),
 *      @OA\Property (property="device_type", type="string"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::CAGE_SERIAL_NUMBER, type="string"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::BORE_TYPE, type="string"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::IS_ALARMED, type="boolean"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::IS_RUNNING, type="boolean"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::COMMUNICATED_AT, type="string", format="date"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::STATUS, type="int", format="int64" ),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::LATITUDE, type="string", example=""),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::LONGITUDE, type="string", example=""),
 *      @OA\Property (property="site_settings", type="array", items=@OA\Items(
 *          @OA\Property(property="key", type="string"),
 *          @OA\Property(property="value", type="string"),
 *      )),
 * )
 */
class SiteUpdateRequest extends FormRequest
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
        $rules = [
            'name' => 'filled|max:100',
            'credit_until' => 'date',
            'customer_property_id' => ['filled', Rule::in(CustomerProperty::query()->pluck('id')->toArray())],
            'site_customers' => ['array'],
            'status' => ['filled', Rule::in([Status::ACTIVE, Status::INACTIVE, Status::TEST_SITE])],
        ];

        return $this->udoseSiteRules($rules);
    }

    public function udoseSiteRules(array $rules): array
    {
        if ($this->get('device_type') === Constants::CONFIGURATION_UDOSE) {
            $rules += [
                'device_id' => [
                    'nullable',
                    'numeric',
                    Rule::in(Device::query()->whereRelation('deviceConfiguration', 'type',
                        Constants::CONFIGURATION_UDOSE)->pluck('id')->toArray()),
                    Rule::notIn(Site::query()->where('id', '!=', request('id'))->pluck('device_id')->toArray()),
                ],
                'credit_type' => [
                    'filled',
                    Rule::in([
                        ServiceTypeConstants::FULL_SERVICE_MODEL_SLUG,
                        ServiceTypeConstants::RESEARCH_AND_DEVELOPMENT_SLUG,
                        ServiceTypeConstants::BUSINESS_CLASSIC_SLUG,
                        ServiceTypeConstants::PROOF_OF_CONCEPT_SLUG,
                        ServiceTypeConstants::RENTAL_SLUG,
                    ]),
                ],
                'bore_type' => ['nullable', Rule::in([Constants::SOLAR_BORE, Constants::MONO_BORE])],
                'cage_serial_number' => ['nullable', 'string'],
                'site_settings' => ['required', 'array'],
                'site_settings.*.key' => ['required', 'string'],
                'site_settings.*.value' => ['required', 'string'],
            ];
        }

        return $rules;
    }
}
