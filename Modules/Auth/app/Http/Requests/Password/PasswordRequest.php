<?php

declare(strict_types=1);

namespace Modules\Auth\Http\Requests\Password;

use Hash;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use Modules\Auth\Models\User;
use OpenApi\Attributes as OAA;

#[OAA\Schema(
    schema: 'PasswordRequest',
    required: ['email', 'old_password', 'password'],
    properties: [
        new OAA\Property(
            property: UserColumnConstant::EMAIL,
            description: 'The email of the user requesting the password change. Must exist in the database.',
            type: 'string',
            format: 'email',
            example: 'user@example.com'
        ),
        new OAA\Property(
            property: UserColumnConstant::PASSWORD,
            description: 'The new password. Must be confirmed, different from the old password, and meet complexity
            requirements (minimum 8 characters, letters, numbers, symbols, and mixed case).',
            type: 'string',
            format: 'password',
            minLength: 8,
            pattern: '(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[\W_]).+',
            example: 'newPassword123!'
        ),
        new OAA\Property(
            property: 'old_password',
            description: 'The current password of the user. Must match the existing password in the database.',
            type: 'string',
            format: 'password',
            example: 'oldPassword123'
        ),
    ],
    type: 'object'
)]
class PasswordRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            UserColumnConstant::PASSWORD => [
                'required', 'confirmed', 'different:old_password',
                Password::min(8)->letters()->numbers()->symbols()->mixedCase(),
            ],
            UserColumnConstant::EMAIL => ['required', 'email', Rule::exists(User::class, UserColumnConstant::EMAIL)],
            'old_password' => [
                'required', function ($attribute, $value, $fail) {
                    $user = User::query()->where(UserColumnConstant::EMAIL,
                        $this->input(UserColumnConstant::EMAIL))->first();
                    if (! $user || ! Hash::check($value, $user->password)) {
                        $fail('Old password is incorrect');
                    }
                },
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
