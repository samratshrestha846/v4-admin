<?php

namespace App\Models;

use App\Constants\Constants;
use Illuminate\Database\Eloquent\Model;

/**
 * @SiteHealthCheckResult
 */
class HealthCheckConfiguration extends Model
{
    public static array $defaultSettings = [
        'checking_enabled' => true,
        'configuration' => [
            'tank_level' => true,
            'tank_level_threshold' => 10,
            'water_flow' => true,
            'water_flow_threshold_hours' => 10,
            'water_leak' => true,
            'max_water_flow_limit' => 10000,
            'max_water_flow_limit_hrs' => 24,
            'min_water_flow' => false,
            'min_water_flow_threshold' => 0,
        ],
    ];

    protected $table = 'site_health_configurations';

    protected $casts = [
        'configuration' => 'object',
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        'site_id',
        'configuration',
        'checking_enabled',
    ];
}
