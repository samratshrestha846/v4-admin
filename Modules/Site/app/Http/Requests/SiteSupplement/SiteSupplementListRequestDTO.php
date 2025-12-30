<?php

declare(strict_types=1);

namespace Modules\Site\Http\Requests\SiteSupplement;

use App\Constants\Constants;

class SiteSupplementListRequestDTO
{
    public function __construct(
        public ?int $siteId = null,
        public ?string $dateFrom = '',
        public ?string $dateTo = '',
        public int $pageSize = Constants::DEFAULT_PAGE_SIZE,
        public ?string $sortBy = 'id',
        public ?string $sortDirection = 'DESC',
    ) {}
}
