<?php

namespace Modules\Horticulture\Repositories\ArmedMessage;

use App\Repositories\BaseDBRepositoryInterface;

/**
 * @ArmedMessageRepositoryInterface
 */
interface ArmedMessageRepositoryInterface extends BaseDBRepositoryInterface
{
    public function getArmMessageFirstBySessionAndUdoseAgId(int $udoseAgId, int $sessionId);
}
