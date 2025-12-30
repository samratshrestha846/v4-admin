<?php

namespace Modules\DITConnect\Http\Requests\Staff;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class StaffRequestDTO implements RequestDTO
{
    private ?string $department;

    private ?string $position;

    private ?string $mobileNumber;

    private ?bool $status = true;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->department = $request->get('department');
        $this->position = $request->get('position');
        $this->mobileNumber = $request->get('mobile_number');

        return $this;
    }

    public function toArray(): array
    {
        return [
            'department' => $this->department,
            'position' => $this->position,
            'mobile_number' => $this->mobileNumber,
            'status' => $this->status,
        ];
    }
}
