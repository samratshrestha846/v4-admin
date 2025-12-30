<?php

namespace Modules\Customer\Http\Requests\Customer;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class OnboardingEmailDTO implements RequestDTO
{
    public int $customerId;

    public ?array $userIds;

    public ?array $senderSnapshot;

    public function fromRequest(FormRequest|Request $request): OnboardingEmailDTO
    {
        $this->customerId = (int) $request->route('id');

        $this->userIds = (array) $request->input('user_ids');

        return $this;
    }

    /**
     * not in use
     */
    public function toArray(): array
    {
        return [

        ];
    }
}
