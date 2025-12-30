<?php

namespace Modules\Site\Repositories\UdoseFeedAnalysis;

use Illuminate\Database\Eloquent\Collection;

/**
 * @UdoseFeedAnalysisInterface
 */
interface UdoseFeedAnalysisInterface extends \App\Repositories\BaseRepositoryInterface
{
    public function stationManagerFeedAnalysisQuery($siteIds, $fromDate): Collection|array;

    public function customerFeedAnalysisQuery($customer, $fromDate): Collection|array;
}
