<?php

namespace App\Http\Resources\TwentyFourHour;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

class RainFallGeoJsonResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'type' => 'Feature',
            'properties' => [
                'name' => $this->site->name,
                'OBJECTID' => $this->site_id,
                'date' => Carbon::parse($this->message_date)->format('Y/m/d'),
                'doserinfo' => $this->site?->device?->serial_number,
                'rainfallda' => $this->rainfall ?: 0,
            ],
            'geometry' => [
                'type' => 'Point',
                'coordinates' => [(float) $this->site->longitude, (float) $this->site->latitude],
            ],
        ];
    }
}
