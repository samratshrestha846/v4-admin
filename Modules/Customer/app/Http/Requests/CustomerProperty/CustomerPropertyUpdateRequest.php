<?php

namespace Modules\Customer\Http\Requests\CustomerProperty;

use App\Constants\Status;
use App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant;
use App\Models\Region;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Modules\Auth\Models\User;
use Modules\Customer\Models\Customer;
use Modules\Site\Models\Site;

/**
 * @CustomerPropertyUpdateRequest
 */

/**
 * @OA\Schema (
 *     description="Customer Property Create Request",
 *     title="Customer Property Create Request",
 *     schema="CustomerPropertyUpdateRequest",
 *
 *     @OA\Xml(
 *         name="CustomerPropertyUpdateRequest"
 *     ),
 *
 *     @OA\Property (property=\Modules\Customer\Models\Concerns\ColumnConstants\CustomerPropertyColumnConstant::NAME, type="string",  example="Brunnet"),
 *     @OA\Property (property=\Modules\Customer\Models\Concerns\ColumnConstants\CustomerPropertyColumnConstant::REGION_ID, type="int",  format="int64", example="1"),
 *     @OA\Property (property=\Modules\Customer\Models\Concerns\ColumnConstants\CustomerPropertyColumnConstant::CUSTOMER_ID, type="int", format="int64" , example="1"),
 *     @OA\Property (property=\Modules\Customer\Models\Concerns\ColumnConstants\CustomerPropertyColumnConstant::IS_ACTIVE, type="boolean", example="true"),
 *     @OA\Property(property=\Modules\Customer\Models\Concerns\ColumnConstants\CustomerPropertyColumnConstant::REASON, type="string", example="reason"),
 *     @OA\Property(property="territory_managers", type="array", items=@OA\Items(type="integer")),
 *     @OA\Property (property=\Modules\Customer\Models\Concerns\ColumnConstants\CustomerPropertyColumnConstant::SETTINGS, type="object",
 *        @OA\Property(property="optiweigh", type="object",
 *            @OA\Property(property="client_id", type="int", format="int64", example="1"),
 *            @OA\Property(property="is_enable", type="boolean", example="true"),
 *        ),
 *        @OA\Property(property="ceres_tag",
 *                  type="object", properties={
 *                    @OA\Property(property="enable_alert_type_activity_threshold_none", type="bool", example=true),
 *                    @OA\Property(property="enable_alert_type_activity_threshold_low", type="bool", example=true),
 *                    @OA\Property(property="enable_alert_type_activity_threshold_high", type="bool", example=true),
 *                    @OA\Property(property="enable_frequent_alert_type_activity_threshold_none", type="bool", example=true),
 *                    @OA\Property(property="enable_frequent_alert_type_activity_threshold_low", type="bool", example=true),
 *                    @OA\Property(property="enable_frequent_alert_type_activity_threshold_high", type="bool", example=true),
 *                    @OA\Property(property="frequency_alert_type_activity_threshold_none", type="bool", example=720),
 *                    @OA\Property(property="frequency_alert_type_activity_threshold_low", type="bool", example=720),
 *                    @OA\Property(property="frequency_alert_type_activity_threshold_high", type="bool", example=720),
 *                }
 *       ),
 *    ),
 *    @OA\Property(
 *       property="customer_property_managers",
 *       type="array",
 *
 *       @OA\Items(type="integer"),
 *       example={1, 2, 3}
 *    ),
 * )
 */
class CustomerPropertyUpdateRequest extends FormRequest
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
            'region_id' => ['filled', Rule::in(Region::pluck('id'))],
            'customer_id' => ['filled', Rule::in(Customer::pluck('id'))],
            'name' => ['filled', 'max:250'],
            'is_active' => [
                'filled', Rule::in([Status::ACTIVE, Status::INACTIVE]), function ($attribute, $value, $fail) {
                    $activeSites = Site::where(SiteColumnConstant::CUSTOMER_PROPERTY_ID, $this->route('id'))
                        ->where(SiteColumnConstant::STATUS, Status::ACTIVE)
                        ->exists();
                    if ($value === Status::INACTIVE && $activeSites) {
                        $fail('This customer property cannot be set to inactive because it has active sites associated with it. Please deactivate or remove the active sites first.');
                    }
                },
            ],
            'reason' => ['nullable'],
            'settings.ceres_tag' => [
                'nullable',
                'required_array_keys:enable_alert_type_activity_threshold_none,enable_alert_type_activity_threshold_low,enable_alert_type_activity_threshold_high,enable_frequent_alert_type_activity_threshold_none,enable_frequent_alert_type_activity_threshold_low,enable_frequent_alert_type_activity_threshold_high,frequency_alert_type_activity_threshold_none,frequency_alert_type_activity_threshold_low,frequency_alert_type_activity_threshold_high',
                'array',
            ],
            'customer_property_managers' => ['nullable', 'array'],
            'settings.ceres_tag.enable_alert_type_activity_threshold_none' => [
                'nullable', 'bool', function ($attribute, $value, $fail) {
                    if (! is_bool($value)) {
                        $fail("The $attribute must be a boolean.");
                    }
                },
            ],
            'settings.ceres_tag.enable_alert_type_activity_threshold_low' => [
                'nullable', 'bool', function ($attribute, $value, $fail) {
                    if (! is_bool($value)) {
                        $fail("The $attribute must be a boolean.");
                    }
                },
            ],
            'settings.ceres_tag.enable_alert_type_activity_threshold_high' => [
                'nullable', 'bool', function ($attribute, $value, $fail) {
                    if (! is_bool($value)) {
                        $fail("The $attribute must be a boolean.");
                    }
                },
            ],
            'settings.ceres_tag.enable_frequent_alert_type_activity_threshold_none' => [
                'nullable', 'bool', function ($attribute, $value, $fail) {
                    if (! is_bool($value)) {
                        $fail("The $attribute must be a boolean.");
                    }
                },
            ],
            'settings.ceres_tag.enable_frequent_alert_type_activity_threshold_low' => [
                'nullable', 'bool', function ($attribute, $value, $fail) {
                    if (! is_bool($value)) {
                        $fail("The $attribute must be a boolean.");
                    }
                },
            ],
            'settings.ceres_tag.enable_frequent_alert_type_activity_threshold_high' => [
                'nullable', 'bool', function ($attribute, $value, $fail) {
                    if (! is_bool($value)) {
                        $fail("The $attribute must be a boolean.");
                    }
                },
            ],
            'settings.ceres_tag.frequency_alert_type_activity_threshold_none' => [
                'nullable', 'integer', function ($attribute, $value, $fail) {
                    if (! is_int($value)) {
                        $fail("The $attribute must be an integer.");
                    }
                },
            ],
            'settings.ceres_tag.frequency_alert_type_activity_threshold_low' => [
                'nullable', 'integer', function ($attribute, $value, $fail) {
                    if (! is_int($value)) {
                        $fail("The $attribute must be an integer.");
                    }
                },
            ],
            'settings.ceres_tag.frequency_alert_type_activity_threshold_high' => [
                'nullable', 'integer', function ($attribute, $value, $fail) {
                    if (! is_int($value)) {
                        $fail("The $attribute must be an integer.");
                    }
                },
            ],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($this->input('customer_property_managers') && count($this->input('territory_managers'))) {
                $users = User::whereIn('id', $this->input('customer_property_managers'))
                    ->where('customer_id', $this->input('customer_id'))
                    ->where('status', Status::ACTIVE)
                    ->get();
                if ($users->count() !== count($this->input('customer_property_managers', []))) {
                    $validator->errors()->add('customer_property_managers',
                        'Invalid customer property managers provided');
                }
            }
            $this->checkIfTerritoryManagersAreNotCustomer($validator);

            $this->conditionallyValidateOptiweigh($validator);
        });
    }

    private function checkIfTerritoryManagersAreNotCustomer(Validator $validator): void
    {
        if ($this->input('territory_managers') && count($this->input('territory_managers'))) {
            $users = User::whereIn('id', $this->input('territory_managers'))
                ->whereNull('customer_id')
                ->where('status', Status::ACTIVE)
                ->get();
            if ($users->count() !== count($this->input('territory_managers'))) {
                $validator->errors()->add('territory_managers', 'Invalid territory managers provided');
            }
        }
    }

    private function conditionallyValidateOptiweigh(Validator $validator): void
    {
        $customerId = $this->input('customer_id');

        if (! $customerId) {
            return;
        }

        $customer = Customer::find($customerId);

        if (! $customer || ! is_array($customer->subscribed_products ?? [])) {
            return;
        }

        $subscribed = $customer->subscribed_products;
        $isUBotOnly = count($subscribed) === 1 && in_array('ubot', $subscribed, true);

        if (! $isUBotOnly) {
            $optiweigh = $this->input('settings.optiweigh');

            if (! is_array($optiweigh)) {
                $validator->errors()->add('settings.optiweigh', 'The optiweigh settings are required.');

                return;
            }

            if (! array_key_exists('client_id', $optiweigh)) {
                $validator->errors()->add('settings.optiweigh.client_id', 'The client_id field is required.');
            } elseif (! is_int($optiweigh['client_id'])) {
                $validator->errors()->add('settings.optiweigh.client_id', 'The client_id must be an integer.');
            }

            if (! array_key_exists('is_enable', $optiweigh)) {
                $validator->errors()->add('settings.optiweigh.is_enable', 'The is_enable field is required.');
            } elseif (! is_bool($optiweigh['is_enable'])) {
                $validator->errors()->add('settings.optiweigh.is_enable', 'The is_enable must be a boolean.');
            }
        }
    }
}
