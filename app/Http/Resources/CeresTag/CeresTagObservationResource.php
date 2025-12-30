<?php

namespace App\Http\Resources\CeresTag;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Annotations as OA;

/**
 * @CeresTagObservationResource
 */

/**
 * @OA\Schema(
 *     description="Customer Resource",
 *     title="Customer Model",
 *     schema="CeresTagObservationResource",
 *
 *     @OA\Xml(
 *         name="CeresTagObservationResource"
 *     ),
 *
 *     @OA\Property(property="type", type="string", example="Feature"),
 *     @OA\Property(property="properties", type="object", properties={
 *         @OA\Property(property="id", type="number", example=1),
 *         @OA\Property(property="fid", type="number", example=1),
 *         @OA\Property(property="name", type="string", example="asd"),
 *         @OA\Property(property="datetime", type="string", format="datetime"),
 *         @OA\Property(property="temp", type="number"),
 *     }),
 *     @OA\Property(property="geometry", type="object", properties={
 *         @OA\Property(property="type", type="string", example="Point"),
 *         @OA\Property(property="corodinates", type="array", items=@OA\Items(type="number")),
 *     }),
 * )
 */
class CeresTagObservationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     */
    public function toArray($request): array
    {
        $payload = [
            'type' => 'Feature',
            'properties' => array_merge([
                'id' => $this->resource->getAttribute('id'),
                'customer_property_id' => $this->resource->getAttribute('customer_property_id'),
                'esn' => $this->resource->getAttribute('esn'),
                'vid' => $this->resource->ceresTag->vid,
                'ceres_tag_id' => $this->resource->ceresTag->id,
                'firmware_version' => $this->resource->ceresTag->firmware_version,
                'datetime' => $this->resource->getAttribute('observation_date'),
            ], $this->resource->getAttribute('data')),
            'geometry' => [
                'type' => 'Point',
                'coordinates' => [
                    isset($this->resource->getAttribute('data')['Longitude']) ? (float) $this->resource->getAttribute('data')['Longitude'] : null,
                    isset($this->resource->getAttribute('data')['Latitude']) ? (float) $this->resource->getAttribute('data')['Latitude'] : null,
                ],
            ],
        ];

        return $payload;
    }

    private function getPropertiesObjectToArray(): array
    {
        $properties = [];
        foreach (array_keys(get_object_vars($this->resource->getAttribute('data'))) as $key) {
            $properties[$key] = $this->resource->getAttribute('data')->{$key};
        }

        return $properties;
    }

    private function getMappedActivityData($activityNumber): string
    {
        $activityNumbers = [
            0 => ' No reading (for this packet) - Do not display',
            1 => 'Very Low',
            2 => 'Low',
            3 => ' Slightly Low',
            4 => ' Normal',
            5 => ' Slightly High',
            6 => 'High',
            7 => ' Very High',
        ];

        return $activityNumbers[$activityNumber];
    }

    private function mapLocationAccuracy($locationAccuracyNumber): string
    {
        $locationAccuracy = [0 => '≤2metres',
            1 => '≤5 metres',
            2 => '≤10 metres',
            3 => '≤25 metres',
            4 => '≤50 metres',
            5 => '≤100 metres',
            6 => '>100m accuracy',
            7 => 'No GPS accuracy was determined for this data packet]',
        ];

        return $locationAccuracy[$locationAccuracyNumber];
    }

    private function mapActivityDateFrame($activityNumber): string
    {
        $carbon = Carbon::createFromDate($this->resource->getAttribute('observation_date'));
        $date = $carbon->format('Y-m-d');
        $timeTo = $carbon->addMinutes(($activityNumber - 1) * -60)->format('H:i:s');
        $timeFrom = $carbon->addMinutes(-60)->format('H:i:s');
        $dateFrom = $carbon->addMinutes(-60)->format('Y-m-d');
        if ($dateFrom !== $date) {
            return 'Activity around '.$dateFrom.' '.$timeFrom.' to '.$date.' '.$timeTo;
        }

        return 'Activity around '.$date.' '.$timeFrom.' to '.$timeTo;
    }
}
