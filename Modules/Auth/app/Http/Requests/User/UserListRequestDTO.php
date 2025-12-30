<?php

declare(strict_types=1);

namespace Modules\Auth\Http\Requests\User;

use App\Constants\Constants;
use Modules\Auth\Enums\Platform;

class UserListRequestDTO
{
    public function __construct(
        public ?array $roleId = null,
        public ?int $userId = null,
        public ?int $customerId = null,
        public ?int $customerPropertyId = null,
        public ?string $search = null,
        public ?int $status = null,
        public int $pageSize = Constants::DEFAULT_PAGE_SIZE,
        public ?Platform $platform = null,
    ) {}
}
