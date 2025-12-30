<?php

namespace App\Repositories\CustomerSubscription;

use App\Repositories\BaseRepository;
use Illuminate\Http\Request;
use Modules\Customer\Models\CustomerSubscription;

/**
 * @CustomerSubscriptionRepository
 */
class CustomerSubscriptionRepository extends BaseRepository implements CustomerSubscriptionInterface
{
    public function __construct(CustomerSubscription $customerSubscription)
    {
        parent::__construct($customerSubscription);
    }

    /**
     * @return CustomerSubscription
     */
    public function store(Request $request): array
    {
        $attributes = $request->all();
        $customerSubscriptions = [];
        $supplementIds = [];
        $pricesData = $attributes['prices'];
        foreach ($pricesData as $priceData) {
            $criteria = [
                'customer_property_id' => $attributes['customer_property_id'],
                'supplement_id' => $priceData['supplement_id'],
                'cost_per_ltr' => $priceData['cost_per_ltr'],
                'is_active' => true,
            ];
            $supplementIds[] = $priceData['supplement_id'];
            $this->model->where('customer_property_id', $attributes['customer_property_id'])
                ->where('supplement_id', $priceData['supplement_id'])
                ->where('cost_per_ltr', '!=', $priceData['cost_per_ltr'])
                ->where('is_active', true)
                ->update([
                    'is_active' => false,
                ]);
            $customerSubscriptions[] = $this->model->firstOrCreate($criteria, $criteria);
        }
        $this->model->where('customer_property_id', $attributes['customer_property_id'])
            ->whereNotIn('supplement_id', $supplementIds)
            ->where('is_active', true)
            ->update([
                'is_active' => false,
            ]);

        return $customerSubscriptions;
    }
}
