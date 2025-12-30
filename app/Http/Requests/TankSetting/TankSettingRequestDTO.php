<?php

namespace App\Http\Requests\TankSetting;

use App\Concerns\DTO\RequestDTO;
use App\Models\Concerns\ColumnConstants\TankSettingColumnConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class TankSettingRequestDTO implements RequestDTO
{
    public ?float $tankCapacity;

    public ?float $tankHeight;

    public ?float $diameter;

    public ?float $density;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->tankCapacity = (float) $request->input(TankSettingColumnConstant::TANK_CAPACITY);
        $this->tankHeight = (float) $request->input(TankSettingColumnConstant::TANK_HEIGHT);
        $this->diameter = (float) $request->input(TankSettingColumnConstant::DIAMETER);
        $this->density = (float) $request->input(TankSettingColumnConstant::DENSITY);

        return $this;
    }

    public function toArray(): array
    {
        return [
            TankSettingColumnConstant::TANK_CAPACITY => $this->tankCapacity,
            TankSettingColumnConstant::TANK_HEIGHT => $this->tankHeight,
            TankSettingColumnConstant::DIAMETER => $this->diameter,
            TankSettingColumnConstant::DENSITY => $this->density,
        ];
    }
}
