<?php

namespace Modules\Customer\Listeners;

use Modules\Customer\Events\CustomerUpdated;

class CustomerUpdatedListener
{
    /**
     * Create the event listener.
     */
    public function __construct() {}

    /**
     * Handle the event.
     */
    public function handle(CustomerUpdated $event): void
    {
        activity_log('customer', $event->getCustomer()->id, 'update', $event->getCustomer(), $event->getCustomerClone());
    }
}
