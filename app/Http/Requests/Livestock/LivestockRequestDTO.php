<?php

namespace App\Http\Requests\Livestock;

use App\Concerns\DTO\RequestDTO;
use App\Models\Concerns\ColumnConstants\Livestock\LivestockColumnConstants;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class LivestockRequestDTO implements RequestDTO
{
    public string $name;

    public float $emissionFactor;

    public float $aeToDseFactor;

    public ?float $isStandardAEToDSEFactor;

    public ?float $perDayWaterConsumptionInLister;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->name = (string) $request->input(LivestockColumnConstants::NAME);
        $this->emissionFactor = (float) $request->input(LivestockColumnConstants::EMISSION_FACTOR);
        $this->aeToDseFactor = (int) $request->input(LivestockColumnConstants::AE_TO_DSE_FACTOR);
        $this->isStandardAEToDSEFactor = (bool) $request->input(LivestockColumnConstants::IS_STANDARD_AE_TO_DSE_FACTOR);
        $this->perDayWaterConsumptionInLister = (float) $request->input(LivestockColumnConstants::PER_DAY_WATER_CONSUMPTION_IN_LITER);

        return $this;
    }

    public function toArray(): array
    {
        return [
            LivestockColumnConstants::NAME => $this->name,
            LivestockColumnConstants::EMISSION_FACTOR => $this->emissionFactor,
            LivestockColumnConstants::AE_TO_DSE_FACTOR => $this->aeToDseFactor,
            LivestockColumnConstants::IS_STANDARD_AE_TO_DSE_FACTOR => $this->isStandardAEToDSEFactor,
            LivestockColumnConstants::PER_DAY_WATER_CONSUMPTION_IN_LITER => $this->perDayWaterConsumptionInLister,
        ];
    }
}
