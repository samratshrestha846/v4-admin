<?php

namespace Modules\Customer\Http\Requests\Customer;

use App\Constants\Constants;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerColumnConstant;

class CustomerListRequestDTO
{
    public function __construct(
        public bool $isActive = true,
        public ?string $search = null,
        public int $pageSize = Constants::DEFAULT_PAGE_SIZE,
        public ?array $subscribedProducts = [],
        public ?string $sortBy = null,
        public ?string $sortDirection = null,
    ) {}

    public function fromRequest(FormRequest|Request $request): self
    {

        $this->isActive = $request->input(CustomerColumnConstant::IS_ACTIVE, true);
        $this->search = $request->input('search');
        $this->pageSize = $request->input('page_size', Constants::DEFAULT_PAGE_SIZE);
        $this->subscribedProducts = $request->filled('subscribed_products')
            ? json_decode($request->input('subscribed_products'), true)
            : null;
        $this->sortBy = $request->input('sort_by');
        $this->sortDirection = $request->input('sort_direction');

        return $this;
    }
}
