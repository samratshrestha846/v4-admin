<?php

namespace Modules\Horticulture\Http\Requests\CropLifeCycle;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Modules\Horticulture\Models\Concerns\ColumnConstants\CropLifeCycleColumnConstant;

class CropLifeCycleRequestDTO implements RequestDTO
{
    public int $cropId;

    public string $cropStageName;

    public int $startedInDays;

    public int $endedInDays;

    public function fromRequest(FormRequest|Request $request): CropLifeCycleRequestDTO
    {
        $this->cropId = (int) $request->input(CropLifeCycleColumnConstant::CROP_ID);
        $this->cropStageName = (string) $request->input(CropLifeCycleColumnConstant::CROP_STAGE_NAME);
        $this->startedInDays = (int) $request->input(CropLifeCycleColumnConstant::STARTED_IN_DAYS);
        $this->endedInDays = (int) $request->input(CropLifeCycleColumnConstant::ENDED_IN_DAYS);

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            CropLifeCycleColumnConstant::CROP_ID => $this->cropId,
            CropLifeCycleColumnConstant::CROP_STAGE_NAME => $this->cropStageName,
            CropLifeCycleColumnConstant::STARTED_IN_DAYS => $this->startedInDays,
            CropLifeCycleColumnConstant::ENDED_IN_DAYS => $this->endedInDays,
        ];
    }
}
