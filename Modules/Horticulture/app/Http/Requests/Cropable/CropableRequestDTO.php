<?php

namespace Modules\Horticulture\Http\Requests\Cropable;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Modules\Horticulture\Models\Concerns\ColumnConstants\BlockCropColumnConstant;

class CropableRequestDTO implements RequestDTO
{
    public ?string $dateFrom;

    public ?string $dateTo;

    public ?int $cropId;

    public ?int $numberOfPlants;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->dateFrom = $request->input(BlockCropColumnConstant::DATE_FROM);
        $this->dateTo = $request->input(BlockCropColumnConstant::DATE_TO);
        $this->cropId = $request->input(BlockCropColumnConstant::CROP_ID);
        $this->numberOfPlants = $request->input(BlockCropColumnConstant::NUMBER_OF_PLANTS);

        return $this;
    }

    public function toArray(): array
    {
        return [
            BlockCropColumnConstant::DATE_FROM => $this->dateFrom,
            BlockCropColumnConstant::DATE_TO => $this->dateTo,
            BlockCropColumnConstant::CROP_ID => $this->cropId,
            BlockCropColumnConstant::NUMBER_OF_PLANTS => $this->numberOfPlants,
        ];
    }
}
