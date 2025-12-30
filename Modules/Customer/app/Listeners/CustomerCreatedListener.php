<?php

namespace Modules\Customer\Listeners;

use Modules\Customer\Events\CustomerCreated;

class CustomerCreatedListener
{
    /**
     * Create the event listener.
     */
    public function __construct() {}

    /**
     * Handle the event.
     */
    public function handle(CustomerCreated $event): void
    {
        activity_log('customer', $event->getCustomer()->id, 'create', $event->getCustomer());
    }
}
