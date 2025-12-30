<?php

declare(strict_types=1);

namespace Modules\Auth\Http\Requests\User;

use App\Constants\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;

class UserUpdatePatchRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            UserColumnConstant::STATUS => ['required', Rule::in(Status::ACTIVE, Status::INACTIVE)],
        ];
    }
}
