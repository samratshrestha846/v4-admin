<?php

namespace Modules\Horticulture\Http\Requests\UdoseAgDailyMessage;

use Illuminate\Foundation\Http\FormRequest;

class UdoseAgDailyMessageListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules()
    {
        return [
            'page_size' => ['integer'],
            'search' => ['nullable', 'string'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date'],
        ];
    }
}
