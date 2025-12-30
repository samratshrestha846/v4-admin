<?php

namespace App\Services\RequestServices\Horticulture;

use App\Services\RequestServices\BaseRequestService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Modules\Horticulture\Http\Resources\RunningVolumeResource;
use Modules\Horticulture\Repositories\RunningVolume\RunningVolumeRepositoryInterface;

class RunningVolumeRequestService extends BaseRequestService
{
    public function __construct(private RunningVolumeRepositoryInterface $runningVolumeRepository)
    {
        $this->jsonResource = new RunningVolumeResource([]);
    }

    public function getRunningVolumeMessage(Request $request, int $udoseAgId, int $sessionId): array|Collection|\Illuminate\Support\Collection
    {
        return $this->collectionToResource($this->runningVolumeRepository->getRunningVolumeWhere($request, $udoseAgId, $sessionId));
    }
}
