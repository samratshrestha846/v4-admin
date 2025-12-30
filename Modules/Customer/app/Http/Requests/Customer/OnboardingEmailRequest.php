<?php

namespace Modules\Customer\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Auth\Models\User;

class OnboardingEmailRequest extends FormRequest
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
        $user = new User;

        return [
            'user_ids' => ['nullable', 'array'],
            'user_ids.*' => [
                'numeric',
                Rule::exists($user->getConnectionName().'.'.$user->getTable(), 'id')
                    ->where(function ($query) {
                        $query->where('customer_id', $this->route('id'));
                    }),
            ],
        ];
    }

    /**
     * @return string[]
     */
    public function messages(): array
    {
        return [
            'user_ids.array' => 'The :attribute field must be an array of user IDs.',
            'user_ids.*.integer' => 'Each :attribute must be a valid integer.',
            'user_ids.*.exists' => 'One or more selected :attribute are invalid or do not belong to this customer.',
        ];
    }
}
