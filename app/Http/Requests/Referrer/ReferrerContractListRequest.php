<?php

namespace App\Http\Requests\Referrer;

use App\Models\Concerns\ColumnConstants\ReferrerColumnConstant;
use App\Models\Referrer;
use Illuminate\Foundation\Http\FormRequest;

class ReferrerContractListRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if ($this->route('id')) {
            $this->merge([ReferrerColumnConstant::USER_ID => Referrer::findOrFail($this->route('id'))?->user_id]);
        }
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'referrer_id' => ['nullable', 'numeric'],
            'effective_date_from' => ['nullable', 'date_format:Y-m-d'],
            'effective_date_to' => ['nullable', 'date_format:Y-m-d'],
            'expiry_date_from' => ['nullable', 'date_format:Y-m-d'],
            'expiry_date_to' => ['nullable', 'date_format:Y-m-d'],
        ];
    }
}
