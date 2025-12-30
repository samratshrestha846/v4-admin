<?php

namespace App\Http\Requests\LabTest;

use App\Models\Concerns\ColumnConstants\LabSampleColumnConstant;
use App\Models\LabSample;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Modules\Auth\Models\User;
use Modules\Customer\Models\CustomerProperty;
use Modules\Site\Models\Site;

/**
 * @OA\Schema (
 *      description="Lab Sample model",
 *      title="Lab Sample model",
 *      schema="LabSample",
 *
 *      @OA\Xml(
 *          name="LabSample"
 *      ),
 *
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\LabSampleColumnConstant::SITE_ID, type="number"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\LabSampleColumnConstant::CUSTOMER_PROPERTY_ID, type="number"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\LabSampleColumnConstant::SAMPLE_ID, type="string"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\LabSampleColumnConstant::LAB_SAMPLE_TYPE_ID, type="number"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\LabSampleColumnConstant::LAB_TEST_PARAM_ID, type="number"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\LabSampleColumnConstant::SAMPLE_KIND, type="string"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\LabSampleColumnConstant::COLLECTED_DATETIME, type="string"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\LabSampleColumnConstant::RECEIVED_DATETIME, type="string"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\LabSampleColumnConstant::SAMPLE_TAKEN_BY, type="number"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\LabSampleColumnConstant::LATITUDE, type="string"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\LabSampleColumnConstant::LONGITUDE, type="string"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\LabSampleColumnConstant::ANIMAL_SPECS, type="string"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\LabSampleColumnConstant::PADDOCK, type="string"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\LabSampleColumnConstant::GRASS_SPECIES, type="string"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\LabSampleColumnConstant::COMMENTS, type="string"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\LabSampleColumnConstant::FILE, type="string"),
 *      @OA\Property (property=\App\Models\Concerns\ColumnConstants\LabSampleColumnConstant::DEFAULT_TEST_PARAMETERS, type="array",
 *
 *          @OA\Items(
 *              type="object",
 *
 *              @OA\Property(property="key", type="string", description="Key", example="freshness_score"),
 *              @OA\Property(property="name", type="string", description="Name", example="Freshness Score"),
 *              @OA\Property(property="unit", type="string", description="Unit", example="mg/L")
 *          )
 *      )
 * )
 */
class LabSampleRequest extends FormRequest
{
    protected ?User $user;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation(): void
    {
        if ($this->route('id')) {
            /** @var LabSample $labSample */
            $labSample = LabSample::query()->findOrFail($this->route('id'));
            $this->merge(['id' => $labSample->id]);
        }

        if ($this->input('email')) {
            $this->user = User::query()->where('email', $this->input('email'))->first();
            if ($this->user) {
                $this->merge([
                    LabSampleColumnConstant::SAMPLE_TAKEN_BY => $this->user->id,
                ]);
            }
        }

        if ($this->has(LabSampleColumnConstant::DEFAULT_TEST_PARAMETERS)) {
            $defaultTestParameters = $this->get(LabSampleColumnConstant::DEFAULT_TEST_PARAMETERS);
            $jsonArray = is_array($defaultTestParameters) ? $defaultTestParameters : json_decode(str_replace([
                "\r\n", "\r", "\n",
            ], '', $defaultTestParameters), true);

            $this->merge([
                LabSampleColumnConstant::DEFAULT_TEST_PARAMETERS => $jsonArray,
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            LabSampleColumnConstant::LAB_SAMPLE_TYPE_ID => 'required|exists:lab_sample_types,id',
            LabSampleColumnConstant::SITE_ID => ['nullable', Rule::exists(Site::class, 'id')],
            LabSampleColumnConstant::CUSTOMER_PROPERTY_ID => ['nullable', Rule::exists(CustomerProperty::class, 'id')],
            LabSampleColumnConstant::SAMPLE_TAKEN_BY => ['required', Rule::exists(User::class, 'id')],
            LabSampleColumnConstant::FILE => 'mimes:pdf',
            LabSampleColumnConstant::SAMPLE_ID => ['nullable'],
            LabSampleColumnConstant::SAMPLE_KIND => ['nullable'],
            LabSampleColumnConstant::COLLECTED_DATETIME => ['required'],
            LabSampleColumnConstant::RECEIVED_DATETIME => ['required'],
            LabSampleColumnConstant::LATITUDE => ['nullable'],
            LabSampleColumnConstant::LONGITUDE => ['nullable'],
            LabSampleColumnConstant::ANIMAL_SPECS => ['nullable'],
            LabSampleColumnConstant::PADDOCK => ['nullable'],
            LabSampleColumnConstant::GRASS_SPECIES => ['nullable'],
            LabSampleColumnConstant::COMMENTS => ['nullable'],
            LabSampleColumnConstant::DEFAULT_TEST_PARAMETERS => ['array'],
        ];
    }
}
