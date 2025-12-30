<?php

namespace App\Services\RequestServices;

use App\Constants\Constants;
use App\Constants\Status;
use App\Enums\EmailLogTypeEnum;
use App\Http\Resources\EmailLog\EmailLogResource;
use App\Models\Concerns\ColumnConstants\EmailLogColumnConstant;
use App\Repositories\EmailLog\EmailLogRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use Modules\Auth\Models\User;
use Modules\Auth\Repositories\User\UserRepository;

class EmailLogRequestService extends BaseRequestService
{
    public function __construct(
        protected EmailLogRepositoryInterface $emailLogRepository,
        protected UserRepository $userRepository,
    ) {
        $this->jsonResource = new EmailLogResource([]);
    }

    public function getPaginatedList(Request $request): LengthAwarePaginator
    {
        return $this->emailLogRepository->getPaginated(
            $request->input('page_size', Constants::DEFAULT_PAGE_SIZE),
        );
    }

    public function getDetail(int $id): JsonResource|Model
    {
        return $this->toJsonResource($this->emailLogRepository->getById($id));
    }

    public function getListByCustomerId(int $customerId): Collection
    {
        /** @var Collection<int,User> $users */
        $users = $this->userRepository->getAllByKey(
            key: UserColumnConstant::CUSTOMER_ID,
            value: $customerId,
            closure: function ($builder) {
                $builder->select('id')->where(UserColumnConstant::STATUS, Status::ACTIVE);
            }
        );

        /** @var Collection */
        return $this->emailLogRepository->getAllByKey(
            key: EmailLogColumnConstant::TYPE,
            value: EmailLogTypeEnum::ONBOARDING->value,
            closure: function ($builder) use (&$users) {
                $builder->whereIn(
                    EmailLogColumnConstant::RECIPIENT_ID,
                    $users->pluck('id')->toArray()
                );
            }
        );
    }
}
