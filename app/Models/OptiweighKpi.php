<?php

namespace App\Models;

use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Modules\Customer\Models\CustomerProperty;
use OpenApi\Annotations as OA;

/**
 * @OptiweighKpi
 *
 * @property int $id
 * @property int $customer_property_id
 * @property int $avg_weight_on_day
 * @property int $animal_count
 * @property Carbon $date
 */

/**
 * @OA\Schema (
 *     description="OptiweighKpi Model",
 *     title="OptiweighKpi Model",
 *     schema="OptiweighKpi",
 *
 *     @OA\Xml(
 *         name="OptiweighKpi"
 *     ),
 *
 *     @OA\Property(property="id", type="integer", example="1"),
 *     @OA\Property(property="customer_property_id", type="integer", example="1"),
 *     @OA\Property(property="avg_weight_on_day", type="integer", example="400"),
 *     @OA\Property(property="animal_count", type="integer", example="50"),
 *     @OA\Property(property="date", type="string", example="2021-07-19 02:22:18"),
 * )
 */
class OptiweighKpi extends Model
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $fillable = [
        'customer_property_id',
        'avg_weight_on_day',
        'animal_count',
        'date',
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    public function customerProperty(): BelongsTo
    {
        return $this->belongsTo(CustomerProperty::class);
    }
}
