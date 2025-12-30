<?php

declare(strict_types=1);

namespace Modules\Site\Http\Requests\UbotSite;

use Illuminate\Foundation\Http\FormRequest;

class UbotSiteListRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'search' => ['nullable'],
            'page_size' => ['nullable', 'integer'],
            'customer_property_id' => ['nullable', 'integer'],
            'customer_id' => ['nullable', 'integer'],
            'status' => ['nullable', 'integer'],
        ];
    }
}
