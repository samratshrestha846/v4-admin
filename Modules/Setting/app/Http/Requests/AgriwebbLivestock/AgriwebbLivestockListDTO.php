<?php

namespace Modules\Setting\Http\Requests\AgriwebbLivestock;

use App\Constants\Constants;

class AgriwebbLivestockListDTO
{
    public function __construct(
        public int $pageSize = Constants::DEFAULT_PAGE_SIZE,
        public ?string $dateFrom = null,
        public ?string $dateTo = null,
        public ?string $search = null,
    ) {}
}
