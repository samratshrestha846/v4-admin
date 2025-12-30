<?php

namespace Modules\Auth\Http\Requests\Role;

use App\Models\Spatie\Permission;
use App\Models\Spatie\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Modules\Auth\Enums\Platform;
use OpenApi\Attributes as OAA;

#[OAA\Schema(
    schema: 'RoleRequest',
    title: 'Role Request',
    description: 'Detailed Role Request',
    properties: [
        new OAA\Property(property: 'name', description: 'Name', type: 'string', example: 'Super Admin'),
        new OAA\Property(property: 'platform', description: 'Platform', type: 'string', example: 'Uhub'),
        new OAA\Property(property: 'permission_ids', description: 'Permissions', type: 'array', items: new OAA\Items(type: 'integer')),
    ]
)]
class RoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255',
                Rule::unique(Role::class)->where(function ($query) {
                    $query->where('platform', $this->input('platform'));
                })->ignore($this->route('id'))],
            'platform' => ['required', Rule::in(Platform::values())],
            'permission_ids' => ['nullable', 'array'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($this->input('permission_ids')) {
                $permissions = Permission::whereIn('id', $this->input('permission_ids'))->pluck('id');
                if ($permissions->count() !== count($this->input('permission_ids'))) {
                    $validator->errors()->add('permission_ids', 'Some of the permissions are not valid');
                }
            }
        });
    }
}
