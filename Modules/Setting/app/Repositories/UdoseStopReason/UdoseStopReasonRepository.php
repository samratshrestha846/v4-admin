<?php

declare(strict_types=1);

namespace Modules\Setting\Repositories\UdoseStopReason;

use App\Repositories\BaseDBRepository;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Modules\Setting\Models\UdoseStopReason;

class UdoseStopReasonRepository extends BaseDBRepository implements UdoseStopReasonRepositoryInterface
{
    public function getExportQuery(?Closure $closure = null): Builder
    {
        $query = $this->model()->newQuery();

        if ($closure instanceof Closure) {
            $closure($query);
        }

        return $query;
    }

    protected function model(): UdoseStopReason
    {
        return new UdoseStopReason;
    }
}
