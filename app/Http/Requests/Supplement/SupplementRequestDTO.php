<?php

namespace App\Http\Requests\Supplement;

use App\Concerns\DTO\RequestDTO;
use App\Models\Concerns\ColumnConstants\Supplement\SupplementColumnConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class SupplementRequestDTO implements RequestDTO
{
    public string $name;

    public string $slug;

    public array $nutrition;

    public float $density;

    public bool $isActive;

    public float $standardConcentration;

    public ?float $methaneReducingFactor;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->name = $request->input(SupplementColumnConstant::NAME);
        $this->slug = $request->input(SupplementColumnConstant::SLUG);
        $this->nutrition = $request->input(SupplementColumnConstant::NUTRITION);
        $this->density = $request->input(SupplementColumnConstant::DENSITY);
        $this->isActive = $request->input(SupplementColumnConstant::IS_ACTIVE);
        $this->standardConcentration = (float) $request->input(SupplementColumnConstant::STANDARD_CONCENTRATION);
        $this->methaneReducingFactor = (float) $request->input(SupplementColumnConstant::METHANE_REDUCING_FACTOR);

        return $this;
    }

    public function toArray(): array
    {
        return [
            SupplementColumnConstant::NAME => $this->name,
            SupplementColumnConstant::SLUG => $this->slug,
            SupplementColumnConstant::NUTRITION => $this->nutrition,
            SupplementColumnConstant::DENSITY => $this->density,
            SupplementColumnConstant::IS_ACTIVE => $this->isActive,
            SupplementColumnConstant::METHANE_REDUCING_FACTOR => $this->methaneReducingFactor,
            SupplementColumnConstant::STANDARD_CONCENTRATION => $this->standardConcentration,
        ];
    }
}
