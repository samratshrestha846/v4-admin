<?php

namespace App\Models;

use App\Constants\Constants;
use App\Constants\DBTables;
use App\Models\Concerns\ColumnConstants\SaleColumnConstant;
use App\Models\Relations\SaleRelations;
use App\Observers\SaleObserver;
use Illuminate\Database\Eloquent\Model;

/**
 * @Sale
 *
 * @property int $id
 * @property int $customer_id
 * @property string $product_detail
 * @property float $total_billed_amount
 * @property float $total_received_amount
 * @property int $referrer_id
 * @property bool $is_first_sale
 * @property float $commission_amount
 */
class Sale extends Model implements SaleColumnConstant
{
    use SaleRelations;

    protected $table = DBTables::SALES;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        self::CUSTOMER_ID,
        self::PRODUCT_DETAIL,
        self::TOTAL_BILLED_AMOUNT,
        self::TOTAL_RECEIVED_AMOUNT,
        self::REFERRER_ID,
        self::IS_FIRST_SALE,
        self::COMMISSION_AMOUNT,
        self::PURCHASE_DATE,
        self::BILL_CLEARED_DATE,
        self::EXTERNAL_INVOICE_NUMBER,
    ];

    protected $casts = [
        self::IS_FIRST_SALE => 'boolean',
        self::PURCHASE_DATE => 'date',
        self::BILL_CLEARED_DATE => 'date',
    ];

    public static function boot(): void
    {
        parent::boot();
        Sale::observe(SaleObserver::class);
    }
}
