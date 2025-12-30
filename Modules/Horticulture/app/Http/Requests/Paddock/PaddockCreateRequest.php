<?php

namespace Modules\Horticulture\Http\Requests\Paddock;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Modules\Customer\Models\CustomerProperty;
use Modules\Horticulture\Models\Concerns\ColumnConstants\PaddockColumnConstant;
use Modules\Horticulture\Models\Paddock;
use OpenApi\Annotations as OA;

/**
 * @PaddockCreateRequest
 *
 * @OA\Schema (
 *     description="Paddock Create Request",
 *     title="Paddock Create Request",
 *     schema="PaddockCreateRequest",
 *
 *     @OA\Xml(
 *         name="PaddockCreateRequest"
 *     ),
 *
 *     @OA\Property(property=\Modules\Horticulture\Models\Concerns\ColumnConstants\PaddockColumnConstant::NAME, type="string", example="Paddock"),
 *     @OA\Property(property=\Modules\Horticulture\Models\Concerns\ColumnConstants\PaddockColumnConstant::CUSTOMER_PROPERTY_ID, type="integer", format="int64",example="1"),
 *     @OA\Property(property=\Modules\Horticulture\Models\Concerns\ColumnConstants\PaddockColumnConstant::AREA_IN_HECTARE, type="float", example="10.10"),
 *
 * )
 */
class PaddockCreateRequest extends FormRequest
{
    protected ?CustomerProperty $customerProperty;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            PaddockColumnConstant::NAME => ['required', 'string', 'max:255'],
            PaddockColumnConstant::CUSTOMER_PROPERTY_ID => ['required', 'integer', Rule::in([$this->customerProperty?->id])],
            PaddockColumnConstant::AREA_IN_HECTARE => ['nullable', 'numeric'],
        ];
    }

    public function prepareForValidation(): void
    {
        if ($this->input(PaddockColumnConstant::CUSTOMER_PROPERTY_ID)) {
            $this->customerProperty = CustomerProperty::find($this->request->get(PaddockColumnConstant::CUSTOMER_PROPERTY_ID));
            $this->merge([
                PaddockColumnConstant::CUSTOMER_ID => $this->customerProperty?->customer_id,
            ]);

            return;
        }
        $this->customerProperty = null;
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($this->route('id')) {
                $paddock = Paddock::find($this->route('id'));
                $blockAreaInHectare = $paddock?->blocks()->sum('area_in_hectares');
                if ($blockAreaInHectare > $this->input('area_in_hectare') && ! is_null($paddock->blocks)) {
                    $validator->errors()->add(PaddockColumnConstant::AREA_IN_HECTARE, 'Area of paddock is less thant the sum of associated blocks\'s area');
                }
            }
        });
    }
}
