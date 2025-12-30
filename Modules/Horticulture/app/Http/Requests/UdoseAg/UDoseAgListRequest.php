<?php

namespace Modules\Horticulture\Http\Requests\UdoseAg;

use App\Constants\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Horticulture\Models\Concerns\ColumnConstants\UDoseAgColumnConstant;

class UDoseAgListRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'search' => [''],
            UDoseAgColumnConstant::STATUS => ['nullable', Rule::in([Status::ACTIVE, Status::INACTIVE, Status::TEST_SITE, Status::IDLE])],
            UDoseAgColumnConstant::IS_ALARMED => [''],
            UDoseAgColumnConstant::IS_RUNNING => [''],
            UDoseAgColumnConstant::CUSTOMER_ID => ['nullable'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
