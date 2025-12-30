<?php

declare(strict_types=1);

namespace Modules\Auth\Http\Requests\User;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;

class UserRequestDTO implements RequestDTO
{
    private ?string $firstName;

    private ?string $lastName;

    private ?string $email;

    private ?string $phoneNumber;

    private bool $status = true;

    private ?int $customerId;

    private ?string $profilePicture;

    private ?array $platforms;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->customerId = $request->get(UserColumnConstant::CUSTOMER_ID)
            ? (int) $request->get(UserColumnConstant::CUSTOMER_ID)
            : null;
        $this->firstName = $request->input(UserColumnConstant::FIRST_NAME);
        $this->lastName = $request->input(UserColumnConstant::LAST_NAME);
        $this->email = $request->input(UserColumnConstant::EMAIL);
        $this->phoneNumber = $request->input(UserColumnConstant::PHONE_NUMBER);
        $this->profilePicture = $request->input(UserColumnConstant::PROFILE_PICTURE);
        $this->platforms = $request->input(UserColumnConstant::PLATFORMS) ? (array) $request->input(UserColumnConstant::PLATFORMS) : null;

        return $this;
    }

    public function toArray(): array
    {
        $toArrayData = [
            UserColumnConstant::CUSTOMER_ID => $this->customerId,
            UserColumnConstant::FIRST_NAME => $this->firstName,
            UserColumnConstant::LAST_NAME => $this->lastName,
            UserColumnConstant::PHONE_NUMBER => $this->phoneNumber,
            UserColumnConstant::STATUS => $this->status,
            UserColumnConstant::PROFILE_PICTURE => $this->profilePicture,
        ];

        if (! is_null($this->platforms)) {
            $toArrayData[UserColumnConstant::PLATFORMS] = $this->platforms;
        }
        // is edid
        if ($this->email) {
            $toArrayData[UserColumnConstant::EMAIL] = $this->email;
        }

        return $toArrayData;
    }
}
