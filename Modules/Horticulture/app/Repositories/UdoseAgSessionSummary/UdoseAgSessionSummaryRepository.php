<?php

namespace Modules\Horticulture\Repositories\UdoseAgSessionSummary;

use App\Repositories\BaseDBRepository;
use Modules\Horticulture\Models\UdoseAgSessionSummary;

/**
 * @UdoseAgSessionSummaryRepository
 */
class UdoseAgSessionSummaryRepository extends BaseDBRepository implements UdoseAgSessionSummaryInterface
{
    protected function model(): UdoseAgSessionSummary
    {
        return new UdoseAgSessionSummary;
    }
}
