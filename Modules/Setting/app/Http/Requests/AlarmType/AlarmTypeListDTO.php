<?php

declare(strict_types=1);

namespace Modules\Setting\Http\Requests\AlarmType;

use App\Constants\Constants;

readonly class AlarmTypeListDTO
{
    public function __construct(
        public ?string $severityLevel = null,
        public ?bool $status = null,
        public ?bool $visibleToCustomer = null,
        public ?string $sortBy = 'id',
        public ?string $sortOrder = 'ASC',
        public int $pageSize = Constants::DEFAULT_PAGE_SIZE
    ) {}
}
