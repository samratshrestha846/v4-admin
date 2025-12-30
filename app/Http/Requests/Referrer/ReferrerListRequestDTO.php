<?php

namespace App\Http\Requests\Referrer;

use App\Constants\Constants;

class ReferrerListRequestDTO
{
    public function __construct(public ?string $search = '', public int $pageSize = Constants::DEFAULT_PAGE_SIZE) {}
}
