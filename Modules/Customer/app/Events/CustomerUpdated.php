<?php

namespace Modules\Customer\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Customer\Models\Customer;

class CustomerUpdated
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(protected Customer $customer, protected Customer $customerClone) {}

    public function getCustomerClone(): Customer
    {
        return $this->customerClone;
    }

    public function getCustomer(): Customer
    {
        return $this->customer;
    }
}
