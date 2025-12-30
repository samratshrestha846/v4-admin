<?php

declare(strict_types=1);

namespace Modules\Site\Http\Responses\UdoseSites;

use App\Constants\Constants;
use App\Constants\RoleConstants;
use App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Auth\Http\Resources\User\UserResource;
use Modules\Device\Http\Resources\Device\DeviceShortResource;
use OpenApi\Annotations as OA;

/**
 * @SiteResource
 */

/**
 * @OA\Schema (
 *      description="Site Resource",
 *      title="Site Request",
 *      schema="SiteResource",
 *
 *      @OA\Xml(
 *          name="SiteResource"
 *      ),
 *
 *      @OA\Property (property="id", type="int",  format="int64"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::DEVICE_ID, type="int",  format="int64"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::CUSTOMER_PROPERTY_ID, type="int", format="int64" ),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::NAME, type="string",  example="Brunnet"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::SITE_NUMBER, type="int", format="int64"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::CREDIT_UNTIL, type="string", format="date"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::CREDIT_TYPE, type="string"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::INSTALLATION_TYPE, type="string"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::CAGE_SERIAL_NUMBER, type="string"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::BORE_TYPE, type="string"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::IS_ALARMED, type="boolean"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::IS_RUNNING, type="boolean"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::COMMUNICATED_AT, type="string", format="date"),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::STATUS, type="int", format="int64" ),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::LATITUDE, type="string", example=""),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::LONGITUDE, type="string", example=""),
 *      @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::TRAILER_NO, type="string", example=""),
 *      @OA\Property(property="communication_message", type="string"),
 *      @OA\Property(property="nutrient_level", type="string"),
 *      @OA\Property(property="low_water_flow", type="string"),
 *      @OA\Property(property="tank_run_out_days", type="integer"),
 *      @OA\Property(property="alarm_message", type="string"),
 *      @OA\Property (property="site_customers", type="array", items=@OA\Items(type="string")),
 *      @OA\Property (property="device", type="object",ref="#/components/schemas/DeviceShortResources"),
 *      @OA\Property (property="site_settings", type="array", items=@OA\Items(
 *          @OA\Property(property="key", type="string"),
 *          @OA\Property(property="value", type="string"),
 *      )),
 * )
 */
class SiteResource extends JsonResource
{
    public function toArray($request): array
    {
        $jsonArray = [
            'id' => $this->id,
            SiteColumnConstant::NAME => $this->name,
            SiteColumnConstant::DEVICE_ID => $this->device_id,
            SiteColumnConstant::CUSTOMER_PROPERTY_ID => $this->customer_property_id,
            SiteColumnConstant::SITE_NUMBER => $this->resource->getAttribute('site_number'),
            SiteColumnConstant::CREDIT_UNTIL => $this->credit_until,
            SiteColumnConstant::CREDIT_TYPE => $this->credit_type,
            SiteColumnConstant::IS_ALARMED => $this->is_alarmed,
            SiteColumnConstant::IS_RUNNING => $this->is_running,
            SiteColumnConstant::COMMUNICATED_AT => $this->communicated_at,
            SiteColumnConstant::TRAILER_NO => $this->trailer_no,
            'communication_message' => $this->getCommunicationMessage(),
            'nutrient_level' => $this->latestUdoseRecordFourHour?->tank_level_percent,
            SiteColumnConstant::LATITUDE => $this->resource->getAttribute(SiteColumnConstant::LATITUDE),
            SiteColumnConstant::LONGITUDE => $this->resource->getAttribute(SiteColumnConstant::LONGITUDE),
            'device' => DeviceShortResource::make($this->whenLoaded('device')),
            'customer' => UserResource::make($this->whenLoaded('customer')),
            'latest_setting' => $this->whenLoaded('latestSetting') ? $this->getAttribute('latestSetting') : null,
            'low_water_flow' => $this->udoseHourlyWaterFlowCount(),
            'tank_run_out_days' => ($this->latestUdoseRecordFourHour?->nutrient_tank_level > 0 &&
                $this->udose_record_twenty_four_hours_average_avg_nutrient_flow > 0)
                ? round(
                    ($this->latestUdoseRecordFourHour?->nutrient_tank_level * 1000) / $this->udose_record_twenty_four_hours_average_avg_nutrient_flow
                ) : null,
            'alarm_message' => $this->alarm_message,
            'alarm_type' => $this->whenLoaded('latestUdoseRecordAlarm') ? $this->latestUdoseRecordAlarm?->alarmType : null,
            'site_supplement' => $this->whenLoaded('siteSupplement') ? $this->getAttribute('siteSupplement') : null,
        ];
        if (auth()->user()?->hasAnyRole(
            RoleConstants::ROLE_SUPER_ADMIN,
            RoleConstants::ROLE_ADMIN,
            RoleConstants::ROLE_MANAGER
        )) {
            $jsonArray['trailer_no'] = $this->resource->getAttribute(SiteColumnConstant::TRAILER_NO);
        }

        return $jsonArray;
    }

    protected function getCommunicationMessage(): ?string
    {
        return $this->is_alarmed ? $this->alarmMessage() :
            ($this->is_running ? Constants::COMMUNICATION_STATUS_RUNNING : Constants::COMMUNICATION_STATUS_STOPPED);
    }
}
