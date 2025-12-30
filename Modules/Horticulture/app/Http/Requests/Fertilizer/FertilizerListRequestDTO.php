<?php

namespace Modules\Horticulture\Http\Requests\Fertilizer;

class FertilizerListRequestDTO
{
    public function __construct(
        public ?string $name = '',
        public ?int $status = null
    ) {}
}
