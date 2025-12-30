<?php

namespace App\Http\Requests\CeresTag;

use App\Constants\Constants;

class CeresTagObservationRequestDTO
{
    public function __construct(
        public ?string $asOfDateFrom,
        public ?string $asOfDateTo,
        public ?string $ceresTagId,
        public ?string $customerPropertyId = null,
        public ?int $pageSize = Constants::DEFAULT_PAGE_SIZE,
    ) {}
}
