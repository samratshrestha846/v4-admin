<?php

declare(strict_types=1);

namespace Modules\Customer\Http\Requests\CreditAccount;

use App\Constants\Constants;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class CreditAccountListDTO
{
    public function __construct(
        public int $pageSize = Constants::DEFAULT_PAGE_SIZE,
        public ?string $search = null,
        public ?int $customerId = null,
    ) {}

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->search = $request->input('search');
        $this->pageSize = $request->input('page_size', Constants::DEFAULT_PAGE_SIZE);
        $this->customerId = $request->input('customer_id');

        return $this;
    }
}
