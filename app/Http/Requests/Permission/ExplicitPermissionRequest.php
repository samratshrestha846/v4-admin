<?php

namespace App\Http\Requests\Permission;

use App\Models\Spatie\Permission;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Modules\Auth\Enums\Platform;
use Modules\Auth\Models\User;

class ExplicitPermissionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer'],
            'permission_ids' => ['nullable', 'array'],
            'permission_ids.*' => ['nullable', 'integer', Rule::exists(Permission::class, 'id'),
                function ($attribute, $value, $fail) {
                    if (is_string($value) && is_numeric($value)) {
                        $fail("The {$attribute} cannot be a numeric string.");
                    }
                }],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $user = User::whereId($this->input('user_id'))->first();
            $userPlatforms = $user?->platforms ?: [];
            if (! in_array(Platform::UHUB->value, $userPlatforms, true)) {
                $validator->errors()->add('user_id', 'This user is not a UHUB platform user');
            }
        });
    }
}
