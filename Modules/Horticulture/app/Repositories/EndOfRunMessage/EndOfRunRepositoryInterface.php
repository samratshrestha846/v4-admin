<?php

namespace Modules\Horticulture\Repositories\EndOfRunMessage;

use App\Repositories\BaseDBRepositoryInterface;
use Closure;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

interface EndOfRunRepositoryInterface extends BaseDBRepositoryInterface
{
    public function getEndOfRunWhere(Request $request, int $udoseAgId, int $sessionId): ?Model;

    public function getMessageDateWiseSum(string $columnName, ?Closure $closure = null): Collection;
}
