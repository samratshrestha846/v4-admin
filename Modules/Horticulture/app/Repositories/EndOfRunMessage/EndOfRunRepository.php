<?php

namespace Modules\Horticulture\Repositories\EndOfRunMessage;

use App\Repositories\BaseDBRepository;
use Closure;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Horticulture\Models\UdoseAgEndOfRun;

class EndOfRunRepository extends BaseDBRepository implements EndOfRunRepositoryInterface
{
    public function getEndOfRunWhere(Request $request, int $udoseAgId, int $sessionId): ?Model
    {
        return $this->model()->newQuery()->where(UdoseAgEndOfRun::UDOSE_AG_ID, $udoseAgId)
            ->where(UdoseAgEndOfRun::SESSION_ID, $sessionId)
            ->latest(UdoseAgEndOfRun::MESSAGE_DATE)
            ->firstOrFail();
    }

    protected function model(): UdoseAgEndOfRun
    {
        return new UdoseAgEndOfRun;
    }

    public function getMessageDateWiseSum(string $columnName, ?Closure $closure = null): Collection
    {
        $query = $this->model()->newQuery()
            ->select(DB::raw("Date(message_date) as message_date, sum($columnName) as total_flow"))
            ->groupBy(DB::raw('Date(message_date)'));
        if (! is_null($closure)) {
            $closure($query);
        }

        return $query->get();
    }
}
