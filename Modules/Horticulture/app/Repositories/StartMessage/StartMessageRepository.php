<?php

namespace Modules\Horticulture\Repositories\StartMessage;

use App\Repositories\BaseDBRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Modules\Horticulture\Models\UdoseAgStartMessage;

class StartMessageRepository extends BaseDBRepository implements StartMessageRepositoryInterface
{
    public function getStartMessageWhere(Request $request, int $udoseAgId, int $sessionId): ?Model
    {
        return $this->model()->newQuery()->where(UdoseAgStartMessage::UDOSE_AG_ID, $udoseAgId)
            ->where(UdoseAgStartMessage::SESSION_ID, $sessionId)
            ->latest(UdoseAgStartMessage::MESSAGE_DATE)
            ->firstOrFail();
    }

    protected function model(): UdoseAgStartMessage
    {
        return new UdoseAgStartMessage;
    }
}
