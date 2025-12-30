<?php

namespace App\Http\Requests\Supplement;

use App\Concerns\DTO\RequestDTO;
use App\Models\Concerns\ColumnConstants\Supplement\SupplementNutrientColumnConstantInterface;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class SupplementNutrientRequestDTO implements RequestDTO
{
    public string $name;

    public ?bool $isMethaneReducer;

    public ?float $methaneReducingFactor;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->name = $request->input(SupplementNutrientColumnConstantInterface::NAME);
        $this->isMethaneReducer = (bool) $request->input(
            SupplementNutrientColumnConstantInterface::IS_METHANE_REDUCER,
            false
        );
        $this->methaneReducingFactor = $request->input(
            SupplementNutrientColumnConstantInterface::METHANE_REDUCING_FACTOR
        );

        return $this;
    }

    public function toArray(): array
    {
        return [
            SupplementNutrientColumnConstantInterface::NAME => $this->name,
            SupplementNutrientColumnConstantInterface::IS_METHANE_REDUCER => $this->isMethaneReducer,
            SupplementNutrientColumnConstantInterface::METHANE_REDUCING_FACTOR => $this->methaneReducingFactor,
        ];
    }
}
