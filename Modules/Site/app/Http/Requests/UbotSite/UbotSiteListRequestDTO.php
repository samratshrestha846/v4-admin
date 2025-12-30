<?php

declare(strict_types=1);

namespace Modules\Site\Http\Requests\UbotSite;

use App\Constants\Constants;

class UbotSiteListRequestDTO
{
    public function __construct(
        public ?string $search = '',
        public int $pageSize = Constants::DEFAULT_PAGE_SIZE,
        public ?string $sortBy = '',
        public ?string $sortDirection = 'DESC',
        public ?int $customerPropertyId = null,
        public ?int $customerId = null,
        public ?int $status = null,
    ) {}
}
