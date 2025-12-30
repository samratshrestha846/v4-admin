<?php

namespace App\Models;

use App\Constants\Constants;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @TransportEmission
 *
 * @property int $id
 * @property string $origin
 * @property string $destination
 * @property int $distance
 * @property string $vehicle
 * @property float $emission_per_kg
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 */

/**
 * @OA\Schema (
 *     schema="TransportEmission",
 *     description="TransportEmission Model",
 *     title="TransportEmission Model",
 *     required={"origin", "destination", "distance", "vehicle", "emission_per_kg"},
 *
 *     @OA\Property(property="origin", type="string", description="Origin"),
 *     @OA\Property(property="destination", type="string", description="Destination"),
 *     @OA\Property(property="distance", type="number", description="Distance"),
 *     @OA\Property(property="vehicle", type="string", description="Vehicle"),
 *     @OA\Property(property="emission_per_kg", type="number", description="Emission Per Kg"),
 *     @OA\Property(property="created_at", type="string", description="Created At"),
 *     @OA\Property(property="updated_at", type="string", description="Updated At")
 * )
 */
class TransportEmission extends Model
{
    use HasFactory;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        'origin',
        'destination',
        'distance',
        'vehicle',
        'emission_per_kg',
    ];
}
