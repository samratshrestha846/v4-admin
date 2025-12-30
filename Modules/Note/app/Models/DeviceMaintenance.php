<?php

namespace Modules\Note\Models;

use App\Concerns\Database\Customer\HasCustomerPropertyScope;
use App\Enums\DatabaseConnection;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @DeviceMaintenance
 *
 * @property int $id
 * @property int $site_id
 * @property string $site_name
 * @property int|null $customer_property_id
 * @property string|null $customer_property_name
 * @property int $device_id
 * @property string $device_serial_number
 * @property string $admin_notes
 * @property string $customer_notes
 * @property int $created_by
 * @property CarbonInterface $date
 * @property CarbonInterface|null created_at
 * @property CarbonInterface|null updated_at
 */
class DeviceMaintenance extends Model
{
    use HasCustomerPropertyScope;
    use SoftDeletes;

    protected $connection = DatabaseConnection::DIT_CONNECT->value;

    protected $table = 'device_maintenances';

    protected $fillable = [
        'site_id',
        'site_name',
        'customer_property_id',
        'customer_property_name',
        'device_id',
        'device_serial_number',
        'customer_notes',
        'admin_notes',
        'created_by',
        'date',
    ];

    protected array $dates = ['deleted_at'];

    public function createdBy(): BelongsTo
    {
        return $this->setConnection('auth_db')->belongsTo(User::class, 'created_by');
    }

    public function attachments(): MorphMany
    {
        return $this->morphMany(NoteAttachment::class, 'attachmentable');
    }
}
