<?php

namespace App\Http\Requests\HealthCheck;

use App\Constants\Constants;

class HealthCheckListDTO
{
    public function __construct(
        public ?int $pageSize = Constants::DEFAULT_PAGE_SIZE,
        public ?string $search = null,
        public ?int $customerPropertyId = null
    ) {}
}
