<?php

declare(strict_types=1);

namespace Modules\CarbonCredit\Http\Requests\CarbonCredit;

use Carbon\Carbon;

class CarbonCreditKpiDTO
{
    public function __construct(
        public ?string $dateFrom = null,
        public ?string $dateTo = null,
        public ?int $siteId = null,
        public ?int $customerId = null,
        public ?int $customerPropertyId = null,
    ) {}

    public function getTrendDates(): array
    {
        $days = Carbon::parse($this->dateFrom)->diffInDays(Carbon::parse($this->dateTo));

        return [Carbon::createFromDate($this->dateFrom)->subDays($days)->format('Y-m-d'), $this->dateFrom];
    }
}
