<?php

namespace Modules\Customer\Http\Requests\Customer;

use App\Models\Referrer;
use App\Models\Region;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Auth\Models\User;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant;
use Modules\Customer\Models\Customer;

/**
 * @OA\Schema (
 *      description="Customer model",
 *      title="Customer model",
 *      schema="CustomerRequest",
 *
 *      @OA\Xml(
 *          name="CustomerRequest"
 *      ),
 *
 *      @OA\Property(property=\Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant::BUSINESS_NAME, type="string", example="AACO"),
 *      @OA\Property(property=\Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant::EMAIL, type="string", example="aaco@example.com"),
 *      @OA\Property(property=\Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant::PHONE, type="string", example="0XXXXXXXXX"),
 *      @OA\Property(property=\Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant::SUBSCRIBED_PRODUCTS, type="array", @OA\Items(type="string"), example={"udose", "utank", "ubot"}),
 *      @OA\Property(property=\Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant::SETTINGS, type="object", example={"show_dashboard": true}),
 *      @OA\Property(property=\Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant::REFERRER_ID, type="int", format="int64"),
 *      @OA\Property(property=\Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant::IS_ACTIVE, type="boolean", format="int64"),
 *      @OA\Property(property=\Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant::TRADING_NAME, type="string", example="AACO PTY"),
 *      @OA\Property(property=\Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant::ABN, type="string", example="845 455 454 45"),
 *      @OA\Property (property="owner", type="object", properties={
 *           @OA\Property (property="first_name", type="string", description="First Name", title="First Name"),
 *           @OA\Property (property="last_name", type="string", description="Last Name", title="Last Name"),
 *           @OA\Property (property="email", type="string", description="Email", title="Email"),
 *           @OA\Property (property="phone_number", type="string", description="Phone Number", title="Phone Number"),
 *        },
 *      ),
 *      @OA\Property (property=\Modules\Customer\Models\Concerns\ColumnConstants\CustomerPropertyColumnConstant::NAME, type="string",  example="Brunnet"),
 *      @OA\Property (property=\Modules\Customer\Models\Concerns\ColumnConstants\CustomerPropertyColumnConstant::REGION_ID, type="int",  format="int64", example="1"),
 *      @OA\Property (property="property_settings", type="object",
 *           @OA\Property(property="optiweigh", type="object",
 *                @OA\Property(property="client_id", type="int", format="int64", example="1"),
 *                @OA\Property(property="is_enable", type="boolean", example="true"),
 *            ),
 *      ),
 *      @OA\Property (property="site_managers", type="array",
 *
 *            @OA\Items(type="object", properties={
 *
 *                  @OA\Property (property="first_name", type="string", description="First Name", title="First Name"),
 *                  @OA\Property (property="last_name", type="string", description="Last Name", title="Last Name"),
 *                  @OA\Property (property="email", type="string", description="Email", title="Email"),
 *                  @OA\Property (property="phone_number", type="string", description="Phone Number", title="Phone Number"),
 *            }),
 *       ),
 *
 * )
 */
class CustomerRequest extends FormRequest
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
        $rules = [
            CustomerColumnConstant::BUSINESS_NAME => [
                'required',
                'max:250',
                Rule::unique(Customer::class)->ignore($this->route('id')),
            ],
            CustomerColumnConstant::EMAIL => [
                'nullable',
                'max:100',
                Rule::unique(Customer::class)->ignore($this->route('id')),
            ],
            CustomerColumnConstant::PHONE => [
                'nullable',
                'max:50',
                Rule::unique(Customer::class)->ignore($this->route('id')),
            ],
            CustomerColumnConstant::SUBSCRIBED_PRODUCTS => 'nullable|array',
            CustomerColumnConstant::SETTINGS => 'nullable|array',
            CustomerColumnConstant::SETTINGS.'.show_dashboard' => 'required|boolean',
            CustomerColumnConstant::REFERRER_ID => ['nullable', Rule::exists(Referrer::class, 'id')],
            CustomerColumnConstant::IS_ACTIVE => ['boolean'],
            CustomerColumnConstant::TRADING_NAME => ['nullable', 'string'],
            CustomerColumnConstant::ABN => ['nullable', 'string', 'min:11'],

            'region_id' => ['required', Rule::in(Region::pluck('id'))],
            'name' => ['required', 'max:250'],
            'site_managers' => ['nullable', 'array'],
            'site_managers.*.first_name' => ['required', 'string', 'max:100'],
            'site_managers.*.last_name' => ['string', 'max:100'],
            'site_managers.*.email' => ['required', 'email', 'unique:users,email', 'max:100', 'distinct'],
            'site_managers.*.phone_number' => 'nullable|numeric|regex:/^(?:\+61)?(?:[0-9]{9})$/',
            'owner.first_name' => ['required', 'string', 'max:100'],
            'owner.last_name' => ['string', 'max:100'],
            'owner.email' => ['required', 'email', Rule::unique(User::class, User::EMAIL), 'max:100'],
            'owner.phone_number' => 'nullable|numeric|regex:/^(?:\+61)?(?:[0-9]{9})$/',
        ];

        $subscribed = $this->input(CustomerColumnConstant::SUBSCRIBED_PRODUCTS, []);
        $isUBotOnly = is_array($subscribed) && count($subscribed) === 1 && in_array('uBOT', $subscribed, true);

        if (! $isUBotOnly) {
            $rules['property_settings'] = ['required_array_keys:optiweigh', 'array'];
            $rules['settings.optiweigh'] = ['required_array_keys:client_id,is_enable', 'array'];
            $rules['settings.optiweigh.client_id'] = [
                'nullable',
                'integer',
                function ($attribute, $value, $fail) {
                    if (! is_int($value)) {
                        $fail("The $attribute must be an integer.");
                    }
                },
            ];
            $rules['settings.optiweigh.is_enable'] = ['filled', 'boolean'];
        }

        return $rules;
    }

    protected function prepareForValidation()
    {
        if (is_null($this->input('notification_settings'))) {
            $this->merge(['notification_settings' => [
                'type' => 'alarm',
                'preference' => json_encode(['email']),
                'is_turned_on' => false,
            ]]);
        }
    }
}
