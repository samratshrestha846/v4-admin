<?php

namespace App\Helpers;

use App\Models\Concerns\ColumnConstants\LogColumnConstant;
use App\Models\Log;

class ActivityLog
{
    protected string $modelType;

    protected int $modelId;

    protected string $type;

    protected ?int $userId = null;

    protected ?string $description = null;

    protected array|object|null $oldValue = null;

    protected array|object|null $newValue = null;

    public function setModelType(string $modelType): void
    {
        $this->modelType = $modelType;
    }

    public function setModelId(int $modelId): void
    {
        $this->modelId = $modelId;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function setOldValue(object|array|null $oldValue): void
    {
        $this->oldValue = $oldValue;
    }

    public function setNewValue(object|array $newValue): void
    {
        $this->newValue = $newValue;
    }

    public function logSatelliteCommunication(): void
    {
        $this->setType(LogColumnConstant::TYPE_SATELLITE_COMMUNICATION);
        Log::create($this->toArray());
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }

    public function toArray(): array
    {
        return [
            LogColumnConstant::MODEL_TYPE => $this->modelType,
            LogColumnConstant::MODEL_ID => $this->modelId,
            LogColumnConstant::USER_ID => $this->userId,
            LogColumnConstant::TYPE => $this->type,
            LogColumnConstant::DESCRIPTION => $this->description,
            LogColumnConstant::OLD_VALUE => $this->oldValue,
            LogColumnConstant::NEW_VALUE => $this->newValue,
        ];
    }

    public function setUserId(int $userId): void
    {
        $this->userId = $userId;
    }

    public function createActivityLog(): void
    {
        Log::create($this->toArray());
    }

    public function createNoteLog(): void
    {
        $this->setType(LogColumnConstant::TYPE_NOTE);
        Log::create($this->toArray());
    }
}
