<?php

namespace App\Repositories\CustomerSubscription;

use Illuminate\Http\Request;
use Modules\Customer\Models\CustomerSubscription;

interface CustomerSubscriptionInterface
{
    /**
     * @return CustomerSubscription
     */
    public function store(Request $request): array;
}
