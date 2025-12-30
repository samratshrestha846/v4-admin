<?php

declare(strict_types=1);

namespace Modules\Setting\Http\Requests\UdoseStopReason;

use App\Constants\Constants;

class UdoseStopReasonListDTO
{
    public function __construct(
        public ?int $siteId = null,
        public ?int $customerId = null,
        public ?int $customerPropertyId = null,
        public string $sort = 'id',
        public string $direction = 'desc',
        public int $pageSize = Constants::DEFAULT_PAGE_SIZE
    ) {}
}
