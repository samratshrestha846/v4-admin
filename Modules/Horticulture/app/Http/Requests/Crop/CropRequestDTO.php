<?php

namespace Modules\Horticulture\Http\Requests\Crop;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Modules\Horticulture\Models\Concerns\ColumnConstants\CropColumnConstant;

class CropRequestDTO implements RequestDTO
{
    public string $name;

    public int $lifeSpanInDays;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->name = (string) $request->input(CropColumnConstant::NAME);
        $this->lifeSpanInDays = (int) $request->input(CropColumnConstant::LIFE_SPAN_IN_DAYS);

        return $this;
    }

    public function toArray(): array
    {
        return [
            CropColumnConstant::NAME => $this->name,
            CropColumnConstant::LIFE_SPAN_IN_DAYS => $this->lifeSpanInDays,
        ];
    }
}
