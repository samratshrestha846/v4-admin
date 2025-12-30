<?php

namespace App\Http\Requests\Referrer;

use App\Models\Concerns\ColumnConstants\ReferrerColumnConstant;
use App\Models\Referrer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Auth\Models\User;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema (
 *      description="Referrer Request",
 *      title="Referrer Request",
 *      schema="ReferrerRequest",
 *
 *      @OA\Xml(
 *          name="ReferrerRequest"
 *      ),
 *
 *      @OA\Property (property="first_name", type="string"),
 *      @OA\Property (property="last_name", type="string"),
 *      @OA\Property (property="email", type="string"),
 *      @OA\Property (property="phone_number", type="string"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\ReferrerColumnConstant::USER_ID, type="int", format="int64"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\ReferrerColumnConstant::ADDRESS, type="int", format="int64"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\ReferrerColumnConstant::CONTRACT_FILE, type="string"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\ReferrerColumnConstant::CONTRACT_EFFECTIVE_DATE, type="string", format="date"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\ReferrerColumnConstant::CONTRACT_EXPIRY_DATE, type="string", format="date"),
 * )
 */
class ReferrerRequest extends FormRequest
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
            'first_name' => ['required'],
            'last_name' => [],
            'email' => [
                'required',
                'email',
                Rule::unique(User::class, 'email')->ignore($this->input(ReferrerColumnConstant::USER_ID)),
            ],
            'phone_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique(User::class, 'phone_number')->ignore($this->input(ReferrerColumnConstant::USER_ID)),
            ],
            ReferrerColumnConstant::ADDRESS => ['required'],
            ReferrerColumnConstant::CONTRACT_FILE => [
                $this->route('id') ? 'nullable' : 'required',
                'mimes:pdf',
                'max:10000',
            ],
            ReferrerColumnConstant::CONTRACT_EFFECTIVE_DATE => ['required', 'date_format:Y-m-d'],
            ReferrerColumnConstant::CONTRACT_EXPIRY_DATE => ['required', 'date_format:Y-m-d'],
        ];
    }
}
