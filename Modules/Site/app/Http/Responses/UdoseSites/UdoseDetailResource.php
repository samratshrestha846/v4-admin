<?php

declare(strict_types=1);

namespace Modules\Site\Http\Responses\UdoseSites;

use App\Constants\Constants;
use App\Constants\RoleConstants;
use App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Site\Http\Responses\SiteSetting;

/**
 * @SiteResource
 */
class UdoseDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     */
    public function toArray($request): array
    {
        $detailArray = [
            'id' => $this->id,
            'name' => $this->name,
            'site_number' => $this->site_number,
            'status' => $this->status,
            'credit_until' => $this->credit_until,
            'credit_type' => $this->credit_type,
            'is_alarmed' => $this->is_alarmed,
            'is_running' => $this->is_running,
            'communicated_at' => $this->communicated_at,
            'bore_type' => $this->bore_type,
            'cage_serial_number' => $this->cage_serial_number,
            'communication_message' => $this->getCommunicationMessage(),
            'alarm_message' => $this->alarm_message,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'location_updated_at' => $this->location_updated_at,
            'nutrient_level' => $this->latestFourHour?->tank_level_percent,
            'device' => $this->whenLoaded('device'),
            'latest_setting' => $this->whenLoaded('latestSetting'),
            'latest_twenty_four_hour' => $this->whenLoaded('latestTwentyFourHour'),
            'site_notes' => $this->whenLoaded('siteNotes'),
            'latest_alarm' => $this->whenLoaded('latestAlarm'),
            'location' => $this->whenLoaded('location'),
            'customer_property' => $this->whenLoaded('customerProperty'),
            'udose_record_twenty_four_hour' => $this->whenLoaded('udoseRecordTwentyFourHours'),
            'site_settings' => SiteSetting::collection($this->whenLoaded('siteSettings')),
            'alarm_type' => ($this->resource->getAttribute('is_alarmed') && $this->whenLoaded('latestUdoseRecordAlarm') ? $this->latestUdoseRecordAlarm?->alarmType : null),
            'water_flow_check' => $this->resource->getAttribute('water_flow_check'),
            'site_supplement' => $this->whenLoaded('siteSupplement') ? $this->getAttribute('siteSupplement') : null,
            'site_animal_demographics' => $this->whenLoaded('siteAnimalDemographics'),
        ];

        if (auth()->user()->hasAnyRole(
            RoleConstants::ROLE_SUPER_ADMIN,
            RoleConstants::ROLE_ADMIN,
            RoleConstants::ROLE_MANAGER
        )) {
            $detailArray['trailer_no'] = $this->resource->getAttribute(SiteColumnConstant::TRAILER_NO);
        }

        return $detailArray;
    }

    protected function getCommunicationMessage(): ?string
    {
        return $this->is_alarmed ? $this->alarmMessage() :
            ($this->is_running ? Constants::COMMUNICATION_STATUS_RUNNING : Constants::COMMUNICATION_STATUS_STOPPED);
    }
}
