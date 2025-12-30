<?php

namespace Modules\Horticulture\Http\Requests\Cropable;

use App\Constants\Constants;

class CropLifeCycleListDTO
{
    public function __construct(
        public $pageSize = Constants::DEFAULT_PAGE_SIZE,
        public ?int $cropId = null,
    ) {}
}
