<?php

declare(strict_types=1);

namespace Modules\Site\Http\Requests\UDoseSite;

use App\Constants\Constants;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class UdoseHourlyMessageRequestDTO
{
    public ?array $siteIds;

    public ?array $customerPropertyIds;

    public string $dateFrom;

    public string $dateTo;

    public ?string $timeZone;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->siteIds = $request->input('site_ids') ?: null;
        $this->customerPropertyIds = $request->input('customer_property_ids') ?: null;
        $this->dateFrom = $request->input('date_from');
        $this->dateTo = $request->input('date_to');
        $this->timeZone = $request->input('timezone', Constants::DEFAULT_EXPORT_TIMEZONE);

        return $this;
    }
}
