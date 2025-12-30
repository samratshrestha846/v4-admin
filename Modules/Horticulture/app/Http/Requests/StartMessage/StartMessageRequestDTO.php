<?php

namespace Modules\Horticulture\Http\Requests\StartMessage;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class StartMessageRequestDTO implements RequestDTO
{
    public ?int $sessionId;

    public function fromRequest(FormRequest|Request $request): StartMessageRequestDTO
    {
        $this->sessionId = (int) $request->input('session_id');

        return $this;
    }

    public function toArray(): array
    {
        return [
            'session_id' => $this->sessionId,
        ];
    }
}
