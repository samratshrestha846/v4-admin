<?php

namespace Modules\Site\Repositories\UdoseFeedAnalysis;

use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Modules\Customer\Models\CustomerProperty;
use Modules\Site\Models\UdoseFeedAnalysis;

/**
 * @UdoseFeedAnalysisRepository
 */
class UdoseFeedAnalysisRepository extends BaseRepository implements UdoseFeedAnalysisInterface
{
    public function __construct(UdoseFeedAnalysis $model)
    {
        parent::__construct($model);
    }

    public function customerFeedAnalysisQuery($customer, $fromDate, $related = []): Collection|array
    {
        return UdoseFeedAnalysis::query()
            ->with($related)
            ->whereHas('site', function ($query) use ($customer) {
                $customerProperty = CustomerProperty::where('customer_id', $customer->id)->get();
                $query->whereIn('customer_property_id', $customerProperty->pluck('id')->toArray());
            })->where('created_at', '>', $fromDate)
            ->get();
    }

    public function stationManagerFeedAnalysisQuery($siteIds, $fromDate, $related = []): Collection|array
    {
        return UdoseFeedAnalysis::query()
            ->with($related)
            ->whereIn('site_id', $siteIds)
            ->where('created_at', '>', $fromDate)
            ->get();
    }
}
