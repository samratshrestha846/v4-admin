<?php

declare(strict_types=1);

namespace Modules\Site\Http\Responses\UdoseSites;

use App\Constants\Constants;
use Illuminate\Http\Resources\Json\JsonResource;
use JsonSerializable;

/**
 * @SiteResource
 */
class UdoseListResource extends JsonResource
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
            'id' => $this->id,
            'name' => $this->name,
            'site_number' => $this->site_number,
            'credit_until' => $this->credit_until,
            'credit_type' => $this->credit_type,
            'is_alarmed' => $this->is_alarmed,
            'is_running' => $this->is_running,
            'communicated_at' => $this->communicated_at,
            'cage_serial_number' => $this->cage_serial_number,
            'communication_message' => $this->getCommunicationMessage(),
            'alarm_message' => $this->alarm_message,
            'nutrient_level' => $this->latestFourHour?->tank_level_percent,
            'device' => $this->whenLoaded('device'),
            'latest_setting' => $this->whenLoaded('latestSetting'),
            'low_water_flow' => $this->udoseHourlyWaterFlowCount(),
            'tank_run_out_days' => ($this->latestFourHour?->nutrient_tank_level > 0 &&
                $this->udose_record_twenty_four_hours_average_avg_nutrient_flow > 0)
                ? round(($this->latestFourHour?->nutrient_tank_level * 1000) / $this->udose_record_twenty_four_hours_average_avg_nutrient_flow) : null,
            'udose_record_twenty_four_hour' => $this->whenLoaded('udoseRecordTwentyFourHours'),
        ];
    }

    protected function getCommunicationMessage(): ?string
    {
        return $this->is_alarmed ? $this->alarmMessage() :
            ($this->is_running ? Constants::COMMUNICATION_STATUS_RUNNING : Constants::COMMUNICATION_STATUS_STOPPED);
    }
}
