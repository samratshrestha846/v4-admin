<?php

namespace App\Http\Requests\CeresTag;

use App\Concerns\DTO\RequestDTO;
use App\Models\Concerns\ColumnConstants\CeresTagAlertColumnConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

/**
 * @CeresTagAlertWebhookRequestDTO
 */
class CeresTagAlertWebhookRequestDTO implements RequestDTO
{
    public string $alertType;

    public string $alertTimestamp;

    public string $esn;

    public string $latitude;

    public string $longitude;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->alertType = $request->input('Data')[0]['AlertType'];
        $this->alertTimestamp = $request->input('Data')[0]['AlertTimestamp'];
        $this->esn = $request->input('Data')[0]['ESN'];
        $this->latitude = $request->input('Data')[0]['Latitude'];
        $this->longitude = $request->input('Data')[0]['Longitude'];

        return $this;
    }

    public function toArray(): array
    {
        return [
            CeresTagAlertColumnConstant::ALERT_TYPE => $this->alertType,
            CeresTagAlertColumnConstant::ALERT_TIMESTAMP => $this->alertTimestamp,
            CeresTagAlertColumnConstant::ESN => $this->esn,
            CeresTagAlertColumnConstant::LATITUDE => $this->latitude,
            CeresTagAlertColumnConstant::LONGITUDE => $this->longitude,
        ];
    }
}
