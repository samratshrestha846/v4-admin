<?php

declare(strict_types=1);

namespace Modules\Site\Http\Requests\UbotSite;

use App\Constants\Constants;
use App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant;
use App\Models\Site;
use Illuminate\Validation\Rule;
use Modules\Device\Models\Device;
use Modules\Site\Http\Requests\SiteCreateRequest;

/***
 * @UBotSiteCreateRequest
 */

/**
 * @OA\Schema (
 *      description="UBot Site Request",
 *      title="UBot Site Request",
 *       schema="UBotSiteCreateRequest",
 *
 *      @OA\Xml(
 *           name="UBotSiteCreateRequest"
 *       ),
 *     allOf={@OA\Schema(ref="#/components/schemas/SiteCreateRequest")},
 *
 *     @OA\Property (property=App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant::DEVICE_ID, type="int",  format="int64"),
 *     @OA\Property (property="device_type", type="string", example="ubot"),
 *     @OA\Property (property=App\Models\Concerns\ColumnConstants\TankSettingColumnConstant::TANK_CAPACITY, type="float",example=100.01),
 *     @OA\Property (property=App\Models\Concerns\ColumnConstants\TankSettingColumnConstant::TANK_HEIGHT, type="float",example=100.01),
 *     @OA\Property (property=App\Models\Concerns\ColumnConstants\TankSettingColumnConstant::DIAMETER, type="float",example=100.01),
 *     @OA\Property (property=App\Models\Concerns\ColumnConstants\TankSettingColumnConstant::DENSITY, type="float",example=100.01),
 * )
 */
class UBotSiteCreateRequest extends SiteCreateRequest
{
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            SiteColumnConstant::DEVICE_ID => [
                'required',
                'numeric',
                Rule::in(Device::whereRelation('deviceConfiguration', 'type', Constants::CONFIGURATION_UBOT)
                    ->pluck('id')->toArray()),
                Rule::unique(Site::class)->ignore($this->route('id')),
            ],
        ]);
    }

    public function messages(): array
    {
        return [
            'device_id.exists' => 'Selected UBot device does not exists.',
            'device_id.unique' => 'Selected UBot has already been taken.',
        ];
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            SiteColumnConstant::INSTALLATION_TYPE => $this->input('device_type', Constants::CONFIGURATION_UBOT),
        ]);
    }
}
