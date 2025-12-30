<?php

namespace Modules\Customer\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant;
use Modules\Customer\Models\Customer;

/**
 * @CustomerUpdateRequest
 */
/**
 * @OA\Schema(
 *     schema="OnboardingEmailRequest",
 *     required={},
 *
 *     @OA\Property(
 *         property="user_ids",
 *         type="array",
 *         description="List of user IDs to send onboarding emails to",
 *
 *         @OA\Items(
 *             type="integer",
 *             example=123
 *         )
 *     )
 * )
 */
class CustomerUpdateRequest extends FormRequest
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
            CustomerColumnConstant::REFERRER_ID => [],
            CustomerColumnConstant::IS_ACTIVE => ['boolean'],
            CustomerColumnConstant::TRADING_NAME => ['nullable', 'string'],
            CustomerColumnConstant::ABN => ['nullable', 'string', 'min:11'],
        ];
    }
}
