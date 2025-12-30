<?php

declare(strict_types=1);

namespace Modules\Setting\Repositories\UdoseStopReason;

use App\Repositories\BaseDBRepositoryInterface;
use Closure;
use Illuminate\Database\Eloquent\Builder;

interface UdoseStopReasonRepositoryInterface extends BaseDBRepositoryInterface
{
    public function getExportQuery(?Closure $closure = null): Builder;
}
