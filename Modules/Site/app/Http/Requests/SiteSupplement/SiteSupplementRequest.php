<?php

declare(strict_types=1);

namespace Modules\Site\Http\Requests\SiteSupplement;

use App\Models\Concerns\ColumnConstants\SiteSupplementColumnConstant;
use App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant;
use App\Models\Supplement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Site\Models\Site;
use OpenApi\Attributes as OAA;

#[OAA\Schema(title: 'SiteSupplementRequest', properties: [
    new OAA\Property(property: SiteSupplementColumnConstant::SUPPLEMENT_ID, type: 'integer', format: 'int64'),
    new OAA\Property(
        property: SiteSupplementColumnConstant::BULK_BAG_WEIGHT_IN_KG, type: 'integer', format: 'int64'
    ),
    new OAA\Property(
        property: SiteSupplementColumnConstant::FINAL_SOLUTION_VOLUME, type: 'integer', format: 'int64'
    ),
    new OAA\Property(property: 'nutrients', type: 'array', items: new OAA\Items(properties: [
        new OAA\Property(property: 'supplement_id', type: 'integer', format: 'int64'),
        new OAA\Property(property: 'volume_in_liter', type: 'integer', format: 'int64'),
    ], type: 'object')),
])]
class SiteSupplementRequest extends FormRequest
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
            'site_id' => ['required', Rule::exists(Site::class, 'id')],
            SiteSupplementColumnConstant::SUPPLEMENT_ID => [
                'required',
                Rule::exists(Supplement::class, SupplementColumnConstant::ID),
            ],
            SiteSupplementColumnConstant::BULK_BAG_WEIGHT_IN_KG => ['required', 'integer', 'min:1'],
            SiteSupplementColumnConstant::FINAL_SOLUTION_VOLUME => ['required', 'integer', 'min:1'],
            'nutrients' => ['nullable', 'array'],
            'nutrients.*.supplement_id' => [
                'required',
                'numeric',
                Rule::exists(Supplement::class, SupplementColumnConstant::ID),
            ],
            'nutrients.*.volume_in_liter' => ['required', 'integer', 'min:1'],
        ];
    }

    public function toDto(): SiteSupplementRequestDTO
    {
        return (new SiteSupplementRequestDTO)->fromRequest($this);
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $supplementNutrition = Supplement::findOrFail($this->input('supplement_id'));
            $supplementMinerals = array_values(array_keys((array) $supplementNutrition->nutrition));
            $secondarySupplements = Supplement::whereIn('id', $this->input('nutrients.*.supplement_id'))->get();
            $secondarySupplementMinerals = [];
            $secondarySupplements->each(function ($supplement) use (&$secondarySupplementMinerals) {
                $secondarySupplementMinerals += array_values(array_keys((array) $supplement->nutrition));
            });
            if (array_intersect($secondarySupplementMinerals, $supplementMinerals)) {
                $validator->errors()->add('supplement_id',
                    __('Primary supplement and one of the secondary supplement are not mixable.'));
            }
        });
    }

    public function messages(): array
    {
        return [
            'nutrients.*.supplement_id.exists' => __('The selected supplement does not exist. Please check and try again.'),
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['site_id' => $this->route('id')]);
    }
}
