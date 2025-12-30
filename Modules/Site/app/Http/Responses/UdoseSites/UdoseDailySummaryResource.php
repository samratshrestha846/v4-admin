<?php

declare(strict_types=1);

namespace Modules\Site\Http\Responses\UdoseSites;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use JsonSerializable;

/**
 * @UdoseDailySummaryResource
 */
class UdoseDailySummaryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'message_date' => Carbon::parse($this->message_date)->format('Y-m-d'),
            'rainfall' => $this->rainfall,
            'water_flow' => $this->water_flow,
            'nutrient_flow' => $this->nutrient_flow,
            'expected_nutrient_flow' => $this->expected_nutrient_flow,
            'on_target' => $this->on_target,
            'pump_speed' => $this->pump_speed,
            'dose_count' => $this->dose_count,
            'no_of_livestock' => $this->no_of_livestock,
            'setting' => $this->udoseRecordSetting ? $this->getSetting($this->udoseRecordSetting) : [],
        ];
    }

    public function getSetting($setting)
    {
        return [
            'target_dose' => $setting->target_dose,
            'trigger_point' => $setting->trigger_point,
            'livestock_count' => $setting->livestock_count,
            'supplement_name' => $setting->supplement_name,
        ];
    }
}
