<?php

namespace App\Http\Requests\Log;

use App\Concerns\DTO\RequestDTO;
use App\Models\Concerns\ColumnConstants\LogColumnConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogCreateRequestDTO implements RequestDTO
{
    public string $modelType;

    public int $modelId;

    public string $type;

    public string $description;

    public int $userId;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->modelType = (string) $request->input(LogColumnConstant::MODEL_TYPE);
        $this->modelId = (int) $request->input(LogColumnConstant::MODEL_ID);
        $this->type = (string) $request->input(LogColumnConstant::TYPE);
        $this->description = (string) $request->input(LogColumnConstant::DESCRIPTION);
        $this->userId = (int) Auth::id();

        return $this;
    }

    public function toArray(): array
    {
        return [
            LogColumnConstant::MODEL_TYPE => $this->modelType,
            LogColumnConstant::MODEL_ID => $this->modelId,
            LogColumnConstant::TYPE => $this->type,
            LogColumnConstant::DESCRIPTION => $this->description,
            LogColumnConstant::USER_ID => $this->userId,
        ];
    }
}
