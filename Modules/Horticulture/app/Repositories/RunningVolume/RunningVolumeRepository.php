<?php

namespace Modules\Horticulture\Repositories\RunningVolume;

use App\Repositories\BaseDBRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Modules\Horticulture\Models\UdoseAgRunningVolume;

class RunningVolumeRepository extends BaseDBRepository implements RunningVolumeRepositoryInterface
{
    public function getRunningVolumeWhere(Request $request, int $udoseAgId, int $sessionId): Collection
    {
        return $this->model()->newQuery()->where(UdoseAgRunningVolume::UDOSE_AG_ID, $udoseAgId)
            ->where(UdoseAgRunningVolume::SESSION_ID, $sessionId)
            ->latest(UdoseAgRunningVolume::MESSAGE_DATE)
            ->get();
    }

    protected function model(): UdoseAgRunningVolume
    {
        return new UdoseAgRunningVolume;
    }
}
