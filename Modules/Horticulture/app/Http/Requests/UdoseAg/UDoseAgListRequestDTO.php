<?php

namespace Modules\Horticulture\Http\Requests\UdoseAg;

use App\Constants\Constants;

class UDoseAgListRequestDTO
{
    public function __construct(
        public ?string $search = '',
        public ?int $status = null,
        public ?bool $isRunning = null,
        public ?bool $isAlarmed = null,
        public ?int $customerId = null,
        public ?int $pageSize = Constants::DEFAULT_PAGE_SIZE
    ) {}
}
