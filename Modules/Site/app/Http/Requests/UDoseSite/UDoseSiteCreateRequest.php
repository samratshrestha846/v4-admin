<?php

declare(strict_types=1);

namespace Modules\Site\Http\Requests\UDoseSite;

use App\Constants\AnimalConstants;
use App\Constants\CarbonProjectTypeConstants;
use App\Constants\ConfigurationSetConstants;
use App\Constants\Constants;
use App\Constants\ProductionPhaseConstants;
use App\Constants\ServiceTypeConstants;
use App\Constants\Status;
use App\Models\Site;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Modules\Customer\Models\CustomerProperty;
use Modules\Device\Models\Device;

/**
 * @SiteCreateRequest
 */

/**
 * @OA\Schema (
 *      description="UDose Site Request",
 *      title="UDose Site Request",
 *      schema="UDoseSiteCreateRequest",
 *
 *      @OA\Xml(
 *          name="UDoseSiteCreateRequest"
 *      ),
 *
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::DEVICE_ID, type="int",  format="int64"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::CUSTOMER_PROPERTY_ID, type="int", format="int64" ),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::NAME, type="string",  example="Brunnet"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::CREDIT_UNTIL, type="string", format="date"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::CREDIT_TYPE, type="string"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::CAGE_SERIAL_NUMBER, type="string"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::BORE_TYPE, type="string"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::IS_ALARMED, type="boolean"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::IS_RUNNING, type="boolean"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::COMMUNICATED_AT, type="string", format="date"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::STATUS, type="int", format="int64" ),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::TRAILER_NO, type="string" ),
 *      @OA\Property (property="site_settings", type="array", items=@OA\Items(
 *          @OA\Property(property="key", type="string"),
 *          @OA\Property(property="value", type="string"),
 *      )),
 * )
 */
class UDoseSiteCreateRequest extends FormRequest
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
            'name' => 'required|max:100',
            'credit_until' => 'nullable|date',
            'customer_property_id' => ['required', Rule::exists(CustomerProperty::class, 'id')],
            'site_customers' => ['array'],
            // @Todo: confirm uses of site_customers, seems like frontend is not sending anything like that
            //            'site_customers.*' => [
            //                'sometimes',
            //                'distinct:strict',
            //                Rule::in(User::query()->whereRelation('customer.customerProperties', 'id',
            //                    request('customer_property_id'))->whereRelation('roles', 'name',
            //                        RoleConstants::ROLE_STATION_MANAGER)->pluck('id')),
            //            ],
            'status' => ['required', Rule::in([Status::ACTIVE, Status::INACTIVE, Status::IDLE, Status::PROVISIONED])],
            'device_id' => [
                'required',
                'numeric',
                Rule::in(Device::query()->whereRelation('deviceConfiguration', 'type',
                    Constants::CONFIGURATION_UDOSE)->pluck('id')->toArray()),
                Rule::unique(Site::class)->ignore($this->route('id')),
            ],
            'credit_type' => [
                'required',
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
            'site_settings' => ['nullable', 'array'],
            'site_settings.*.key' => ['required', 'string', Rule::in([
                Str::slug(ConfigurationSetConstants::RAINFALL),
                Str::slug(ConfigurationSetConstants::LIVESTOCK_TYPE),
                Str::slug(ConfigurationSetConstants::AE_TO_DSE_EQUIVALENT),
                Str::slug(ConfigurationSetConstants::CARBON_CREDIT_CALCULATION),
                Str::slug(ConfigurationSetConstants::CARBON_PROJECT_TYPE),
                Str::slug(ConfigurationSetConstants::PRODUCTION_PHASE),
            ])],
            'site_settings.*.value' => ['required',
                function ($attribute, $value, $fail) {
                    $key = request()->input(str_replace('.value', '.key', $attribute));
                    $validValues = [
                        Str::slug(ConfigurationSetConstants::RAINFALL) => ConfigurationSetConstants::RAINFALL_STATUS_OPTIONS,
                        Str::slug(ConfigurationSetConstants::LIVESTOCK_TYPE) => AnimalConstants::ANIMAL_TYPE_OPTIONS,
                        Str::slug(ConfigurationSetConstants::CARBON_CREDIT_CALCULATION) => ConfigurationSetConstants::CARBON_CREDIT_OPTIONS,
                        Str::slug(ConfigurationSetConstants::CARBON_PROJECT_TYPE) => CarbonProjectTypeConstants::CARBON_PROJECT_TYPE_OPTIONS,
                        Str::slug(ConfigurationSetConstants::PRODUCTION_PHASE) => ProductionPhaseConstants::PRODUCTION_PHASE_OPTIONS,
                    ];

                    $aeToDseKey = Str::slug(ConfigurationSetConstants::AE_TO_DSE_EQUIVALENT);
                    if ($key === $aeToDseKey) {
                        if (is_string($value) && is_numeric($value)) {
                            $value = (int) $value;
                        }

                        if (! is_numeric($value)) {
                            $fail('The '.$key.' value must be numeric.');
                        }

                        return;
                    }

                    if (isset($validValues[$key]) && ! in_array($value, $validValues[$key], true)) {
                        $fail('The '.$key.' option must be one of: '.implode(', ', $validValues[$key]));
                    }
                },
            ],
            'trailer_no' => ['nullable'],
            'site_animal_demographics' => ['nullable', 'array'],
            'site_animal_demographics.animal_category' => ['nullable', 'string', Rule::in(AnimalConstants::ANIMAL_CATEGORIES_OPTIONS)],
            'site_animal_demographics.head_count' => ['nullable', 'numeric'],
            'site_animal_demographics.age' => ['nullable', 'numeric'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_property_id.exists' => 'Selected customer property is invalid',
            'device_id.exists' => 'Selected UDOse does not exists',
            'device_id.unique' => 'Selected UDose has already been taken',
        ];
    }
}
