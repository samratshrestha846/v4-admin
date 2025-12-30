<?php

declare(strict_types=1);

namespace Modules\Setting\Http\Requests\UdoseStopReason;

class UdoseStopReasonReportRequestDTO
{
    public function __construct(
        public ?int $siteId = null,
        public ?int $customerId = null,
        public ?int $customerPropertyId = null,
        public ?string $dateFrom = null,
        public ?string $dateTo = null,
    ) {
        $this->dateFrom = $this->dateFrom ?? now()->startOfDay()->subDays(7)->toDateTimeString();
        $this->dateTo = $this->dateTo ?? now()->endOfDay()->toDateTimeString();
    }
}
