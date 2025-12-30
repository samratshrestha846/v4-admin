<?php

namespace Modules\Auth\Http\Requests\Role;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class RoleRequestDTO implements RequestDTO
{
    private ?string $name;

    private ?string $platform;

    private ?string $guardName = 'api';

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->name = $request->input('name');
        $this->platform = $request->input('platform');

        return $this;
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'platform' => $this->platform,
            'guardName' => $this->guardName,
        ];
    }
}
