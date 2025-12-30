<?php

declare(strict_types=1);

namespace Modules\CarbonCredit\Http\Requests\CarbonCredit;

use App\Constants\Constants;
use Carbon\Carbon;
use Modules\CarbonCredit\Models\CarbonCredit;

class CarbonCreditPerformerListDTO
{
    public function __construct(
        public ?string $dateFrom = null,
        public ?string $dateTo = null,
        public ?int $siteId = null,
        public ?int $customerPropertyId = null,
        public ?int $customerId = null,
        public ?string $sortBy = CarbonCredit::DATE_CALCULATED,
        public ?string $sortOrder = 'ASC',
        public int $pageSize = Constants::DEFAULT_PAGE_SIZE,
    ) {}

    public function getTrendDates(): array
    {
        $days = Carbon::parse($this->dateFrom)->diffInDays(Carbon::parse($this->dateTo));

        return [Carbon::createFromDate($this->dateFrom)->subDays($days)->format('Y-m-d'), $this->dateFrom];
    }
}
