<?php

declare(strict_types=1);

namespace Modules\Auth\Http\Requests\User;

use App\Constants\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use Modules\Auth\Models\User;
use Modules\Customer\Models\Customer;

class UserListRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'user_id' => ['nullable', 'integer', Rule::exists(User::class, UserColumnConstant::ID)],
            'customer_id' => ['nullable', 'integer', Rule::exists(Customer::class, 'id')],
            'role_id' => ['nullable', 'integer', Rule::exists('roles', 'id')],
            'search' => ['nullable', 'string'],
            'status' => ['nullable', 'integer', Rule::in([Status::ACTIVE, Status::INACTIVE])],
            'per_page' => ['nullable', 'integer'],
        ];
    }
}
