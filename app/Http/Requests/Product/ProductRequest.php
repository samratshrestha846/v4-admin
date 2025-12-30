<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @OA\Schema(
 *     description="Product Request",
 *     title="Product Request",
 *     schema="ProductRequest",
 *
 *     @OA\Xml(name="ProductRequest"),
 *
 *     @OA\Property(
 *         property="dosing_rate",
 *         type="number",
 *         example=60,
 *         description="The dosing rate of the product"
 *     ),
 *     @OA\Property(
 *         property="water_consumption",
 *         type="number",
 *         example=40,
 *         description="The total water consumption"
 *     ),
 *     @OA\Property(
 *         property="head_count",
 *         type="integer",
 *         example=500,
 *         description="The number of heads (animals)"
 *     ),
 *     @OA\Property(
 *         property="product",
 *         type="string",
 *         enum={"upro_orange", "upro_apple", "upro_grape"},
 *         example="upro_orange_600_utrace_25",
 *         description="The product name or identifier"
 *     )
 * )
 */
class ProductRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'dosing_rate' => ['required', 'numeric'],
            'water_consumption' => ['required', 'numeric'],
            'head_count' => ['required', 'numeric'],
            'product' => ['required', 'string',
                function ($attribute, $value, $fail) {
                    $prices = collect(config('static-data.products.price'))->firstWhere('name', $this->input('product'));

                    if (empty($prices)) {
                        $fail('The selected product ('.$value.') is invalid. Please select another.');

                        return;
                    }

                    if (! in_array($prices['product_name'], array_keys(config('static-data.products.products')), true)) {
                        $fail('The selected product ('.$value.') is invalid.');

                        return;
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'product.required' => 'The product field is required.',
        ];
    }
}
