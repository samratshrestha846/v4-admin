<?php

declare(strict_types=1);

namespace Modules\Site\Http\Responses\UBotSite;

use App\Models\Concerns\ColumnConstants\TankSettingColumnConstant;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     description="Tank Setting Resource",
 *     title="Tank Setting Model",
 *     schema="TankSettingResource",
 *
 *     @OA\Xml(
 *         name="TankSettingResource"
 *     ),
 *
 *     @OA\Property(property="id", type="number"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\TankSettingColumnConstant::SITE_ID, type="number"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\TankSettingColumnConstant::TANK_HEIGHT, type="number"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\TankSettingColumnConstant::TANK_CAPACITY, type="number"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\TankSettingColumnConstant::DIAMETER, type="number"),
 *     @OA\Property(property=\App\Models\Concerns\ColumnConstants\TankSettingColumnConstant::DENSITY, type="number"),
 * )
 */
class TankSettingResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->resource->getAttribute('id'),
            TankSettingColumnConstant::SITE_ID => $this->resource->getAttribute(TankSettingColumnConstant::SITE_ID),
            TankSettingColumnConstant::TANK_HEIGHT => $this->resource->getAttribute(TankSettingColumnConstant::TANK_HEIGHT),
            TankSettingColumnConstant::TANK_CAPACITY => $this->resource->getAttribute(TankSettingColumnConstant::TANK_CAPACITY),
            TankSettingColumnConstant::DENSITY => $this->resource->getAttribute(TankSettingColumnConstant::DENSITY),
            TankSettingColumnConstant::DIAMETER => $this->resource->getAttribute(TankSettingColumnConstant::DIAMETER),
        ];
    }
}
