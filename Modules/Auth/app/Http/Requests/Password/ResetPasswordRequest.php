<?php

declare(strict_types=1);

namespace Modules\Auth\Http\Requests\Password;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use Modules\Auth\Models\Concerns\ColumnConstants\PasswordResetColumnConstant;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use OpenApi\Attributes as OAA;

#[OAA\Schema(
    schema: 'ResetPasswordRequest',
    title: 'Reset Password Request Model',
    description: 'Reset Password',
    properties: [
        new OAA\Property(
            property: UserColumnConstant::PASSWORD,
            title: 'Password',
            description: 'Password',
            type: 'string'
        ),
        new OAA\Property(
            property: PasswordResetColumnConstant::EMAIL,
            title: 'Email',
            description: 'Email',
            type: 'string'
        ),
        new OAA\Property(
            property: PasswordResetColumnConstant::TOKEN,
            title: 'Token',
            description: 'Token',
            type: 'string'
        ),
    ],
    type: 'object',
)]
class ResetPasswordRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            PasswordResetColumnConstant::EMAIL => ['required', 'email'],
            PasswordResetColumnConstant::TOKEN => ['required'],
            // @Todo: Confirm password has been disabled till mobile fixes on production
            UserColumnConstant::PASSWORD => [
                'required', 'different:old_password',
                Password::min(8)->letters()->numbers()->symbols()->mixedCase(),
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
