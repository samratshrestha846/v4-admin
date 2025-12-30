<?php

namespace Modules\Horticulture\Http\Requests\StartMessage;

use Illuminate\Foundation\Http\FormRequest;

class StartMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'session_id' => 'integer',
        ];
    }
}
