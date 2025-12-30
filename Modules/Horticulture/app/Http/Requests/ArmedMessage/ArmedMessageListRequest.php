<?php

namespace Modules\Horticulture\Http\Requests\ArmedMessage;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @ArmedMessageListRequest
 */
class ArmedMessageListRequest extends FormRequest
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
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
        ];
    }
}
