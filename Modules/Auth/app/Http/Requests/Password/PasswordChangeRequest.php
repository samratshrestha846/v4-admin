<?php

declare(strict_types=1);

namespace Modules\Auth\Http\Requests\Password;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use OpenApi\Attributes as OAA;

#[OAA\Schema(
    schema: 'PasswordUpdateRequest',
    title: 'Password change',
    description: 'Change password',
    properties: [
        new OAA\Property(
            property: 'old_password',
            description: 'The current password of the user.',
            type: 'string',
            example: 'currentPassword123'
        ),
        new OAA\Property(
            property: UserColumnConstant::PASSWORD,
            description: 'The new password. Must be confirmed, different from the old password, and meet complexity
            requirements (minimum 8 characters, letters, numbers, symbols, and mixed case).',
            type: 'string',
            minLength: 8,
            pattern: '(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[\W_]).+',
            example: 'NewP@ssword123'
        ),
    ]
)]
class PasswordChangeRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'old_password' => ['required', 'current_password'],
            'password' => [
                'required', 'different:old_password',
                Password::min(8)->letters()->numbers()->symbols()->mixedCase()->uncompromised(),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'password.required' => 'The password field is required.',
            'password.confirmed' => 'The password confirmation does not match.',
            'password.different' => 'The new password must be different from the old password.',
            'password.min' => 'The password must be at least :min characters long.',
            'password.letters' => 'The password must contain at least one letter.',
            'password.numbers' => 'The password must contain at least one number.',
            'password.symbols' => 'The password must contain at least one special character.',
            'password.mixed_case' => 'The password must contain both uppercase and lowercase letters.',
        ];
    }
}
