<?php

namespace App\Models;

use App\Constants\Constants;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

/**
 * @ConfigurationSet
 *
 * @property int $id
 * @property string $key
 * @property array $options
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 */

/**
 * @OA\Schema (
 *     schema="ConfigurationSet",
 *     description="ConfigurationSet Model",
 *     title="ConfigurationSet Model",
 *     required={"key"},
 *
 *     @OA\Property(property="name", type="string", description="Name"),
 *     @OA\Property(property="key", type="string", description="Key"),
 *     @OA\Property(property="options", type="array", description="Options",
 *
 *     @OA\Items(type="string")
 * ),
 * )
 */
class ConfigurationSet extends Model
{
    protected $fillable = [
        'name',
        'key',
        'options',
    ];

    protected $casts = [
        'options' => 'array',
    ];

    public $timestamps = false;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;
}
