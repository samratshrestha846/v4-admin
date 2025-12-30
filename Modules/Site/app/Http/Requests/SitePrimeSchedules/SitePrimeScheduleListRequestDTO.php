<?php

declare(strict_types=1);

namespace Modules\Site\Http\Requests\SitePrimeSchedules;

use App\Constants\Constants;

class SitePrimeScheduleListRequestDTO
{
    public function __construct(
        public ?int $siteId = null,
        public ?string $search = '',
        public int $pageSize = Constants::DEFAULT_PAGE_SIZE,
        public ?string $sortBy = '',
        public ?string $sortDirection = 'DESC',
    ) {}
}
