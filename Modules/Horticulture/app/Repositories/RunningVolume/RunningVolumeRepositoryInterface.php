<?php

namespace Modules\Horticulture\Repositories\RunningVolume;

use App\Repositories\BaseDBRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

interface RunningVolumeRepositoryInterface extends BaseDBRepositoryInterface
{
    public function getRunningVolumeWhere(Request $request, int $udoseAgId, int $sessionId): Collection;
}
