<?php

declare(strict_types=1);

namespace Modules\Site\Http\Requests\UDoseSite;

use App\Constants\Constants;
use Illuminate\Foundation\Http\FormRequest;

class UDoseSiteListRequestDTO
{
    public function __construct(
        public ?string $search = '',
        public int $pageSize = Constants::DEFAULT_PAGE_SIZE,
        public ?string $sortBy = '',
        public ?string $sortDirection = 'ASC',
        public ?string $with = '',
        public ?FormRequest $request = null,
        public ?bool $assignedToMe = null
    ) {}
}
