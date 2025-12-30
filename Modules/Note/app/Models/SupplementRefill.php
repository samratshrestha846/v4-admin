<?php

namespace Modules\Note\Models;

use App\Concerns\Database\Customer\HasSiteScope;
use App\Enums\DatabaseConnection;
use App\Models\Site;
use Carbon\CarbonInterface;
use Carbon\Traits\Date;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @SupplementRefill
 *
 * @property int $id
 * @property int $supplement_id
 * @property float $qty
 * @property int|null $supplement_manufacture_id
 * @property int $stock_location
 * @property string|null $to_location
 * @property int|null $site_id
 * @property int created_by
 * @property int|null updated_by
 * @property Date $date
 * @property string|null $customer_notes
 * @property string|null $site_snapshot
 * @property int|null $storage_tank_id
 * @property string|null $admin_notes
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 */
class SupplementRefill extends Model
{
    use HasSiteScope;

    protected $connection = DatabaseConnection::DIT_CONNECT->value;

    protected $table = 'supplement_refills';

    protected $fillable = [
        'supplement_id',
        'qty',
        'supplement_manufacture_id',
        'stock_location',
        'to_location',
        'site_id',
        'created_by',
        'updated_by',
        'date',
        'customer_notes',
        'storage_tank_id',
        'site_snapshot',
        'admin_notes',
    ];

    protected $casts = [
        'qty' => 'integer',
        'site_snapshot' => 'object',
    ];

    public function supplement(): BelongsTo
    {
        return $this->belongsTo(Supplement::class, 'supplement_id');
    }

    public function supplementManufacture(): BelongsTo
    {
        return $this->belongsTo(SupplementManufacture::class, 'supplement_manufacture_id');
    }

    public function stockLocation(): BelongsTo
    {
        return $this->belongsTo(InventoryLocation::class, 'stock_location');
    }

    public function createdBy(): BelongsTo
    {
        return $this->setConnection('auth_db')->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->setConnection('auth_db')->belongsTo(User::class, 'updated_by');
    }

    public function storageTank(): BelongsTo
    {
        return $this->belongsTo(StorageTank::class, 'storage_tank_id');
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(NoteAttachment::class, 'attachmentable');
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class, 'site_id');
    }
}
