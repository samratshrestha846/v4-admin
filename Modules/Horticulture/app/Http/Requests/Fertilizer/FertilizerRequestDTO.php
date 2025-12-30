<?php

namespace Modules\Horticulture\Http\Requests\Fertilizer;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Modules\Horticulture\Models\Concerns\ColumnConstants\FertilizerColumnConstant;

class FertilizerRequestDTO implements RequestDTO
{
    public ?string $name;

    public ?array $nutritionCombination;

    public ?bool $isActive;

    public float $waterMass;

    public float $fertilizerMass;

    public float $solutionVolume;

    public float $solutionWeight;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->name = (string) $request->input(FertilizerColumnConstant::NAME);
        $this->nutritionCombination = (array) $request->input(FertilizerColumnConstant::NUTRITION_COMBINATION);
        $this->isActive = (bool) $request->input(FertilizerColumnConstant::IS_ACTIVE);
        $this->waterMass = (float) $request->input(FertilizerColumnConstant::WATER_MASS);
        $this->fertilizerMass = (float) $request->input(FertilizerColumnConstant::FERTILIZER_MASS);
        $this->solutionVolume = (float) $request->input(FertilizerColumnConstant::SOLUTION_VOLUME);
        $this->solutionWeight = (float) $request->input(FertilizerColumnConstant::SOLUTION_WEIGHT);

        return $this;
    }

    public function toArray(): array
    {
        return [
            FertilizerColumnConstant::NAME => $this->name,
            FertilizerColumnConstant::NUTRITION_COMBINATION => $this->nutritionCombination,
            FertilizerColumnConstant::IS_ACTIVE => $this->isActive,
            FertilizerColumnConstant::WATER_MASS => $this->waterMass,
            FertilizerColumnConstant::FERTILIZER_MASS => $this->fertilizerMass,
            FertilizerColumnConstant::SOLUTION_VOLUME => $this->solutionVolume,
            FertilizerColumnConstant::SOLUTION_WEIGHT => $this->solutionWeight,
        ];
    }
}
