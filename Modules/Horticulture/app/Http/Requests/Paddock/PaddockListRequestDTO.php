<?php

namespace Modules\Horticulture\Http\Requests\Paddock;

use App\Constants\Constants;

class PaddockListRequestDTO
{
    public function __construct(
        public ?string $search = '',
        public ?int $customerId = null,
        public ?int $customerPropertyId = null,
        public ?int $pageSize = Constants::DEFAULT_PAGE_SIZE
    ) {}
}
