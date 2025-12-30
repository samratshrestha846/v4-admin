<?php

namespace App\Models\DitConnect\Supplement;

use Carbon\CarbonInterface;
use Carbon\Traits\Date;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @SupplementRefill
 *
 * @property int $id
 * @property int $supplement_id
 * @property float $qty
 * @property int|null $supplement_manufacture_id
 * @property int $stock_location
 * @property string $to_location
 * @property int created_by
 * @property int|null updated_by
 * @property Date $date
 * @property string|null $notes
 * @property int|null $storage_tank_id
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 */
class SupplementRefill extends Model
{
    use HasFactory;

    protected $table = 'supplement_refills';

    protected $connection = 'dit_connect';

    protected $fillable = [
        'supplement_id',
        'qty',
        'supplement_manufacture_id',
        'stock_location',
        'to_location',
        'created_by',
        'updated_by',
        'date',
        'notes',
        'storage_tank_id',
    ];
}
