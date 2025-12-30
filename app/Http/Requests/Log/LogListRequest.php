<?php

namespace App\Http\Requests\Log;

use Illuminate\Foundation\Http\FormRequest;

class LogListRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'model_type' => 'nullable|max:255',
            'model_id' => 'nullable|integer',
            'type' => 'nullable|max:255',
            'user_id' => 'nullable|integer',
            'search' => 'nullable|max:255',
            'page_size' => 'nullable|integer',
        ];
    }
}
