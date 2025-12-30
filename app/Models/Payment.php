<?php

namespace App\Models;

use App\Constants\Constants;
use App\Constants\DBTables;
use App\Models\Concerns\ColumnConstants\PaymentColumnConstant;
use App\Observers\Payment\PaymentObserver;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $referrer_id
 * @property float $amount
 * @property string $note
 * @property CarbonInterface $payment_date
 */
class Payment extends Model implements PaymentColumnConstant
{
    protected $table = DBTables::PAYMENTS;

    protected $fillable = [
        PaymentColumnConstant::REFERRER_ID,
        PaymentColumnConstant::AMOUNT,
        PaymentColumnConstant::NOTE,
        PaymentColumnConstant::PAYMENT_DATE,
    ];

    protected $casts = [
        PaymentColumnConstant::PAYMENT_DATE => 'date',
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    public static function boot(): void
    {
        parent::boot();
        Payment::observe(PaymentObserver::class);
    }

    public function referrer(): BelongsTo
    {
        return $this->belongsTo(Referrer::class);
    }
}
