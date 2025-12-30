<?php

namespace Modules\Customer\Http\Requests\CustomerProperty;

use App\Constants\Constants;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class CustomerPropertyListDTO
{
    public ?int $pageSize = Constants::DEFAULT_PAGE_SIZE;

    public ?string $search = null;

    public ?string $sortBy = null;

    public ?string $sortDirection = null;

    public ?string $customerPropertyId = null;

    public ?string $customerId = null;

    public ?int $isActive = null;

    public ?int $regionId = null;

    public ?array $subscribedProducts = [];

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->pageSize = $request->input('page_size', Constants::DEFAULT_PAGE_SIZE);
        $this->search = $request->input('search');
        $this->sortBy = $request->input('sort', 'id');
        $this->sortDirection = $request->input('direction', 'desc');
        $this->customerId = $request->input('customer_id');
        $this->isActive = $request->input('is_active');
        $this->regionId = $request->input('region_id');
        $this->subscribedProducts = $request->filled('subscribed_products')
            ? json_decode($request->input('subscribed_products'), true)
            : null;

        return $this;
    }
}
