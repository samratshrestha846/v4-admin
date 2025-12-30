<?php

namespace Modules\Site\Http\Requests\UDoseSite;

use App\Constants\AnimalConstants;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * @OA\Schema(
 *     schema="SiteAnimalDemographicRequest",
 *     title="Site Animal Demographic Request",
 *     description="Request body data for animal demographic information at a site",
 *     type="object",
 *
 *     @OA\Property(
 *         property="animal_category",
 *         type="string",
 *         nullable=true,
 *         description="The category of the animal",
 *         enum={"steer", "weaner", "ram", "bull", "cow", "ewe", "nanny"}
 *     ),
 *     @OA\Property(
 *         property="head_count",
 *         type="number",
 *         format="int64",
 *         nullable=true,
 *         description="The number of animals (head count)"
 *     ),
 *     @OA\Property(
 *         property="age",
 *         type="number",
 *         format="int64",
 *         nullable=true,
 *         description="The average or representative age of the animals"
 *     )
 * )
 */
class SiteAnimalDemographicRequest extends FormRequest
{
    public function authorize(): true
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'animal_category' => [
                'nullable', 'string', Rule::in(AnimalConstants::ANIMAL_CATEGORIES_OPTIONS),
            ],
            'head_count' => ['nullable', 'numeric'],
            'age' => ['nullable', 'numeric'],
        ];
    }
}
