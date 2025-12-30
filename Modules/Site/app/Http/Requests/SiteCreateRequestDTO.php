<?php

declare(strict_types=1);

namespace Modules\Site\Http\Requests;

use App\Concerns\DTO\RequestDTO;
use App\Constants\Constants;
use App\Models\Concerns\ColumnConstants\V1\SiteColumnConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class SiteCreateRequestDTO implements RequestDTO
{
    public ?int $deviceId;

    public string $name;

    public ?int $siteNumber;

    public ?string $creditType;

    public ?string $creditUntil;

    public ?int $customerPropertyId;

    public ?string $installationType;

    public ?int $status;

    public ?string $boreType;

    public ?string $cageSerialNumber;

    public ?string $latitude;

    public ?string $longitude;

    public ?string $trailerNo;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->deviceId = $request->input(SiteColumnConstant::DEVICE_ID);
        $this->name = $request->input(SiteColumnConstant::NAME);
        $this->siteNumber = (int) $request->input(SiteColumnConstant::SITE_NUMBER);
        $this->creditType = $request->input(SiteColumnConstant::CREDIT_TYPE);
        $this->creditUntil = $request->input(SiteColumnConstant::CREDIT_UNTIL);
        $this->customerPropertyId = $request->input(SiteColumnConstant::CUSTOMER_PROPERTY_ID) ? (int) $request->input(SiteColumnConstant::CUSTOMER_PROPERTY_ID) : null;
        $this->installationType = $request->input(SiteColumnConstant::INSTALLATION_TYPE,
            Constants::CONFIGURATION_UDOSE);
        $this->status = $request->input(SiteColumnConstant::STATUS) ? (int) $request->input(SiteColumnConstant::STATUS) : 0;
        $this->boreType = $request->input(SiteColumnConstant::BORE_TYPE);
        $this->cageSerialNumber = $request->input(SiteColumnConstant::CAGE_SERIAL_NUMBER);
        $this->latitude = $request->input(SiteColumnConstant::LATITUDE);
        $this->longitude = $request->input(SiteColumnConstant::LONGITUDE);
        $this->trailerNo = $request->input(SiteColumnConstant::TRAILER_NO);

        return $this;
    }

    public function toArray(): array
    {
        $data = [
            SiteColumnConstant::DEVICE_ID => $this->deviceId,
            SiteColumnConstant::NAME => $this->name,
            SiteColumnConstant::CREDIT_TYPE => $this->creditType,
            SiteColumnConstant::CREDIT_UNTIL => $this->creditUntil,
            SiteColumnConstant::CUSTOMER_PROPERTY_ID => $this->customerPropertyId,
            SiteColumnConstant::INSTALLATION_TYPE => $this->installationType,
            SiteColumnConstant::STATUS => $this->status,
            SiteColumnConstant::BORE_TYPE => $this->boreType,
            SiteColumnConstant::CAGE_SERIAL_NUMBER => $this->cageSerialNumber,
            SiteColumnConstant::TRAILER_NO => $this->trailerNo,
        ];
        if ($this->siteNumber) {
            $data[SiteColumnConstant::SITE_NUMBER] = $this->siteNumber;
        }

        if ($this->latitude) {
            $data[SiteColumnConstant::LATITUDE] = $this->latitude;
        }
        if ($this->longitude) {
            $data[SiteColumnConstant::LONGITUDE] = $this->longitude;
        }

        return $data;
    }
}
