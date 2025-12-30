<?php

namespace Modules\Horticulture\Http\Requests\Cropable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;
use Modules\Horticulture\Models\Block;
use Modules\Horticulture\Models\BlockCrop;
use Modules\Horticulture\Models\Concerns\ColumnConstants\BlockCropColumnConstant;
use Modules\Horticulture\Models\Crop;
use Modules\Horticulture\Models\Paddock;
use Modules\Horticulture\Models\SubBlock;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema (
 *      description="Cropable Crop Request",
 *      title="Cropable Crop Request",
 *      schema="CropableRequest",
 *
 *      @OA\Xml(
 *          name="CropableRequest"
 *      ),
 *
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\BlockCropColumnConstant::DATE_FROM, type="string", format="date"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\BlockCropColumnConstant::DATE_TO, type="string", format="date"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\BlockCropColumnConstant::CROP_ID, type="int", format="int64"),
 *      @OA\Property (property=Modules\Horticulture\Models\Concerns\ColumnConstants\BlockCropColumnConstant::NUMBER_OF_PLANTS, type="int", format="int64"),
 * )
 */
abstract class CropableRequest extends FormRequest
{
    public ?Paddock $paddock;

    public function rules(): array
    {
        return [
            BlockCropColumnConstant::DATE_FROM => ['required', 'date_format:Y-m-d'],
            BlockCropColumnConstant::CROP_ID => ['nullable', 'numeric'],
            BlockCropColumnConstant::NUMBER_OF_PLANTS => ['nullable', 'numeric'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $blockCropQuery = $this->getCropableRelation()->crops()->where(function (Builder $builder) {
                $builder->where(function (Builder $query) {
                    $query->where(BlockCrop::DATE_FROM, '<', $this->input(BlockCrop::DATE_FROM))
                        ->where(BlockCrop::DATE_TO, '>', $this->input(BlockCrop::DATE_FROM));
                })->orWhere(function (Builder $query) {
                    $query->where(BlockCrop::DATE_TO, '>', $this->input(BlockCrop::DATE_TO))
                        ->where(BlockCrop::DATE_FROM, '<', $this->input(BlockCrop::DATE_TO));
                })
                    ->orWhere(function (Builder $query) {
                        $query->where(BlockCrop::DATE_TO, $this->input(BlockCrop::DATE_TO))
                            ->where(BlockCrop::DATE_FROM, $this->input(BlockCrop::DATE_FROM));
                    });
            });

            if ($this->route('id')) {
                $blockCropQuery->whereNot('id', $this->route('id'));
            }

            $blockCrop = $blockCropQuery->get();
            if ($blockCrop->count()) {
                $validator->errors()->add(BlockCrop::DATE_FROM, 'Block or sub block has already partially or fully been occupied for provided date range.');
            }
        });
    }

    abstract public function getCropableRelation(): Block|SubBlock;

    public function toDto(): CropableRequestDTO
    {
        return (new CropableRequestDTO)->fromRequest($this);
    }

    protected function prepareForValidation(): void
    {
        /** @var Crop $crop */
        $crop = Crop::query()->find($this->input(BlockCropColumnConstant::CROP_ID));
        $this->merge([
            BlockCrop::DATE_TO => Carbon::parse($this->input(BlockCropColumnConstant::DATE_FROM))->addDays($crop->life_span_in_days),
        ]);
    }
}
