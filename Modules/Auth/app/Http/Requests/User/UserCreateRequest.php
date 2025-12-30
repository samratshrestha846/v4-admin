<?php

declare(strict_types=1);

namespace Modules\Auth\Http\Requests\User;

use App\Constants\DBTables;
use App\Constants\RoleConstants;
use App\Enums\DatabaseConnection;
use App\Models\Spatie\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Auth\Enums\Platform;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use Modules\Customer\Models\Customer;
use OpenApi\Attributes as OAA;

#[OAA\Schema(
    schema: 'UserCreateRequest',
    title: 'User Create Request',
    description: 'User Request Model',
    properties: [
        new OAA\Property(
            property: UserColumnConstant::FIRST_NAME,
            description: 'First Name of the User',
            type: 'string',
            maxLength: 100,
            example: 'John'
        ),
        new OAA\Property(
            property: UserColumnConstant::LAST_NAME,
            description: 'Last Name of the User',
            type: 'string',
            maxLength: 100,
            example: 'Doe'
        ),
        new OAA\Property(
            property: UserColumnConstant::EMAIL,
            description: 'User Email Address',
            type: 'string',
            format: 'email',
            maxLength: 100,
            example: 'johndoe@example.com'
        ),
        new OAA\Property(
            property: 'role_id',
            description: 'Role ID of the User',
            type: 'integer',
            example: 2
        ),
        new OAA\Property(
            property: UserColumnConstant::CUSTOMER_ID,
            description: 'Customer ID associated with the User',
            type: 'integer',
            example: 123
        ),
        new OAA\Property(
            property: UserColumnConstant::PHONE_NUMBER,
            description: 'Phone number of the User',
            type: 'string',
            pattern: '/^(?:\+61)?(?:[0-9]{9})$/',
            example: '+61412345678'
        ),
        new OAA\Property(
            property: UserColumnConstant::PLATFORMS,
            description: 'Platforms that user belongs to',
            type: 'array',
            items: new OAA\Items(type: 'string')
        ),
        new OAA\Property(
            property: 'is_dit_staff',
            description: 'Whether the user is a DIT staff member',
            type: 'boolean',
            example: true
        ),
        new OAA\Property(
            property: 'dit',
            description: 'DIT staff details (only if is_dit_staff = true)',
            type: 'object',
            properties: [
                new OAA\Property(property: 'department', type: 'string', example: 'Software', maxLength: 100),
                new OAA\Property(property: 'position', type: 'string', example: 'Frontend Developer', maxLength: 100),
                new OAA\Property(property: 'mobile_number', type: 'string', example: '0412345678', maxLength: 50),
                new OAA\Property(property: 'role_id', type: 'integer', example: 4),
            ]
        ),
        new OAA\Property(
            property: UserColumnConstant::PASSWORD,
            description: 'Password for the new user',
            type: 'string',
            example: 'MySecurePassword123',
            minLength: 8
        ),
        new OAA\Property(
            property: 'password_confirmation',
            description: 'Password confirmation (must match password)',
            type: 'string',
            example: 'MySecurePassword123'
        ),
    ]
)]
class UserCreateRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $platforms = ! ($this->input(UserColumnConstant::PLATFORMS)) ? [Platform::UHUB->value] : $this->input(
            UserColumnConstant::PLATFORMS
        );

        $this->merge([UserColumnConstant::PLATFORMS => $platforms]);
    }

    public function rules(): array
    {
        return [
            UserColumnConstant::FIRST_NAME => ['required', 'string', 'max:100'],
            UserColumnConstant::LAST_NAME => ['nullable', 'string', 'max:100'],
            UserColumnConstant::EMAIL => [
                'required',
                'email',
                'max:100',
                Rule::unique(DatabaseConnection::AUTH_DB->value.'.'.DBTables::USERS, UserColumnConstant::EMAIL),
            ],
            'role_ids' => [
                'required',
                'array',
            ],
            'role_ids.*' => [
                Rule::exists(Role::class, 'id')->where(function ($query) {
                    $query->where('platform', Platform::UHUB->value);
                }),
            ],
            UserColumnConstant::CUSTOMER_ID => [
                'nullable',
                Rule::requiredIf(
                    request('role_id') === Role::where('name', RoleConstants::ROLE_STATION_MANAGER)
                        ->first()
                        ->id
                ),
                Rule::exists(Customer::class, 'id'),
            ],
            UserColumnConstant::PHONE_NUMBER => [
                'nullable',
                'numeric',
                'regex:/^(?:\+61)?(?:[0-9]{9})$/',
            ],
            UserColumnConstant::PLATFORMS => ['nullable', 'array'],
            UserColumnConstant::PLATFORMS.'.*' => ['nullable', Rule::in(array_column(Platform::cases(), 'value'))],
            'is_dit_staff' => ['nullable', 'boolean'],
            'dit.department' => ['required_if:is_dit_staff,true', 'max:100'],
            'dit.position' => ['required_if:is_dit_staff,true', 'max:100'],
            'dit.mobile_number' => ['required_if:is_dit_staff,true', 'max:50'],
            'dit.role_ids' => [
                'required_if:is_dit_staff,true', 'array',
            ],
            'dit.role_ids.*' => [
                Rule::exists(Role::class, 'id')->where(function ($query) {
                    $query->where('platform', Platform::DIT_CONNECT->value);
                }),
            ],
            UserColumnConstant::PASSWORD => ['nullable', 'min:8'],
            'password_confirmation' => ['same:password', 'required_if:password,true'],
        ];
    }

    public function toDto(): UserRequestDTO
    {
        return (new UserRequestDTO)->fromRequest($this);
    }
}
