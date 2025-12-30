<?php

namespace App\Models\Concerns\ColumnConstants;

interface SaleColumnConstant
{
    const CUSTOMER_ID = 'customer_id';

    const PRODUCT_DETAIL = 'product_detail';

    const TOTAL_BILLED_AMOUNT = 'total_billed_amount';

    const TOTAL_RECEIVED_AMOUNT = 'total_received_amount';

    const REFERRER_ID = 'referrer_id';

    const IS_FIRST_SALE = 'is_first_sale';

    const COMMISSION_AMOUNT = 'commission_amount';

    const PURCHASE_DATE = 'purchase_date';

    const BILL_CLEARED_DATE = 'bill_cleared_date';

    const EXTERNAL_INVOICE_NUMBER = 'external_invoice_number';
}
