<?php

declare(strict_types=1);

namespace Modules\Site\Http\Requests\UDoseSite;

use App\Constants\Constants;

class UDoseSiteDashboardListRequestDTO
{
    public function __construct(
        public ?string $search = '',
        public int $pageSize = Constants::DEFAULT_PAGE_SIZE,
        public ?bool $assignedToMe = null,
        public array $filters = [],
        public ?int $customerPropertyId = null,
        public ?int $regionId = null,
        public ?string $sortBy = '',
        public ?string $sortDirection = 'ASC',
    ) {}
}
