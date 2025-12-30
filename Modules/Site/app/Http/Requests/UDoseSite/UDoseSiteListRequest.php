<?php

declare(strict_types=1);

namespace Modules\Site\Http\Requests\UDoseSite;

use Illuminate\Foundation\Http\FormRequest;

class UDoseSiteListRequest extends FormRequest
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
        $sitesCreateRules = [
            'search' => [''],
        ];

        return $sitesCreateRules;
    }
}
