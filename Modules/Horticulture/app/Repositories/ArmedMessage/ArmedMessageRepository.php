<?php

namespace Modules\Horticulture\Repositories\ArmedMessage;

use App\Repositories\BaseDBRepository;
use Illuminate\Database\Eloquent\Model;
use Modules\Horticulture\Models\ArmedMessage;

/**
 * @ArmedMessageRepository
 */
class ArmedMessageRepository extends BaseDBRepository implements ArmedMessageRepositoryInterface
{
    protected function model(): Model
    {
        return new ArmedMessage;
    }

    public function getArmMessageFirstBySessionAndUdoseAgId(int $udoseAgId, int $sessionId): ?Model
    {
        return $this->model()->newQuery()
            ->where(ArmedMessage::UDOSE_AG_ID, $udoseAgId)->where(ArmedMessage::SESSION_ID, $sessionId)
            ->latest()
            ->firstOrFail();
    }
}
