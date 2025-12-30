<?php

namespace Modules\Horticulture\Repositories\StartMessage;

use App\Repositories\BaseDBRepositoryInterface;
use Illuminate\Http\Request;

interface StartMessageRepositoryInterface extends BaseDBRepositoryInterface
{
    public function getStartMessageWhere(Request $request, int $udoseAgId, int $sessionId);
}
