<?php

namespace Modules\Note\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NoteListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'page_size' => ['integer', 'nullable', 'min:1'],
            'date_from' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:date_to'],
            'date_to' => ['nullable', 'date_format:Y-m-d'],
            'device_serial_number' => ['nullable', 'string'],
            'performer_id' => ['nullable', 'integer'],
            'customer_property_id' => ['nullable', 'integer'],
        ];
    }
}
