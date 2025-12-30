<?php

namespace App\Http\Requests\Log;

use App\Constants\Constants;

class LogRequestDTO
{
    public function __construct(
        public ?string $modelType,
        public ?int $modelId,
        public ?string $type,
        public ?int $userId,
        public ?string $search,
        public ?int $pageSize = Constants::DEFAULT_PAGE_SIZE

    ) {}
}
