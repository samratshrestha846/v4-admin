<?php

namespace App\Http\Requests\Supplement;

use App\Constants\DBTables;
use App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * @OA\Schema (
 *      description="Supplement Request",
 *      title="Supplement Request",
 *      schema="SupplementRequest",
 *
 *      @OA\Xml(
 *          name="SupplementRequest"
 *      ),
 *
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant::NAME, type="string",),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant::SLUG, type="string"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant::NUTRITION, type="object"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant::DENSITY, type="float"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant::IS_ACTIVE, type="boolean"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant::METHANE_REDUCING_FACTOR, type="numeric", example=73),
 * )
 */
class SupplementRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            SupplementColumnConstant::NAME => ['required'],
            SupplementColumnConstant::SLUG => [
                'required',
                Rule::unique(DBTables::SUPPLEMENTS)->where(function ($query) {
                    $query->where(SupplementColumnConstant::IS_ACTIVE, true);
                })->ignore($this->route('id')),
            ],
            SupplementColumnConstant::NUTRITION => ['required', 'array'],
            SupplementColumnConstant::NUTRITION.'.*' => ['numeric'],
            SupplementColumnConstant::DENSITY => ['required', 'numeric'],
            SupplementColumnConstant::IS_ACTIVE => ['required', 'boolean'],
            SupplementColumnConstant::METHANE_REDUCING_FACTOR => ['nullable', 'numeric', 'lte:100', 'gte:0'],
            SupplementColumnConstant::STANDARD_CONCENTRATION => ['required', 'numeric'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        // @Todo: Need to have discussion before deleting this code. Need to check how to calculate supplement's carbon credit
        //        $this->nutrientNames = App::make(SupplementNutrientRepositoryInterface::class)->getAllNonMethaneReducer(
        //        )->pluck('name')->toArray();
        //
        //        $validator->after(function (Validator $validator) {
        //            $inputNutrients = array_keys($this->input(SupplementColumnConstant::NUTRITION));
        //
        //            $nutrientNamesNotFound = array_diff($inputNutrients, $this->nutrientNames);
        //            if ((bool) $nutrientNamesNotFound) {
        //                $validator->errors()->add(
        //                    SupplementColumnConstant::NUTRITION,
        //                    'Some of the nutrient(s) is/are not found in accepted nutrients - '.implode(
        //                        ', ',
        //                        $nutrientNamesNotFound
        //                    )
        //                );
        //            }
        //        });
    }
}
