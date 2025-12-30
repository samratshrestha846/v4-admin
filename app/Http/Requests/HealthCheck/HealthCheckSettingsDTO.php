<?php

namespace App\Http\Requests\HealthCheck;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class HealthCheckSettingsDTO implements RequestDTO
{
    public bool $checkingEnabled;

    public bool $tankLevel;

    public ?int $tankLevelThreshold;

    public bool $waterFlow;

    public ?int $waterFlowThresholdHours;

    public bool $waterLeak;

    public ?int $maxWaterFlowLimit;

    public ?int $maxWaterFlowLimitHrs;

    public array $configuration = [];

    public bool $minWaterFlow;

    public ?int $minWaterFlowThreshold;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->checkingEnabled = (bool) $request->input('checking_enabled');
        $this->tankLevel = (bool) $request->input('tank_level');
        $this->tankLevelThreshold = (int) $request->input('tank_level_threshold');
        $this->waterFlow = (bool) $request->input('water_flow');
        $this->waterFlowThresholdHours = (int) $request->input('water_flow_threshold_hours');
        $this->waterLeak = (bool) $request->input('water_leak');
        $this->maxWaterFlowLimit = (int) $request->input('max_water_flow_limit');
        $this->maxWaterFlowLimitHrs = (int) $request->input('max_water_flow_limit_hrs');
        $this->minWaterFlow = (bool) $request->input('min_water_flow');
        $this->minWaterFlowThreshold = (int) $request->input('min_water_flow_threshold');

        return $this;
    }

    public function toArray(): array
    {
        $this->configuration = [
            'tank_level' => $this->tankLevel,
            'tank_level_threshold' => $this->tankLevelThreshold,
            'water_flow' => $this->waterFlow,
            'water_flow_threshold_hours' => $this->waterFlowThresholdHours,
            'water_leak' => $this->waterLeak,
            'max_water_flow_limit' => $this->maxWaterFlowLimit,
            'max_water_flow_limit_hrs' => $this->maxWaterFlowLimitHrs,
            'min_water_flow' => $this->minWaterFlow,
            'min_water_flow_threshold' => $this->minWaterFlowThreshold,
        ];

        return [
            'checking_enabled' => $this->checkingEnabled,
            'configuration' => $this->configuration,
        ];
    }
}
