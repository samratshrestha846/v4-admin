<?php

namespace App\Models;

use App\Constants\Constants;
use Illuminate\Database\Eloquent\Model;

/**
 * @ApplicationMonitoring
 *
 * @property int $id
 * @property int $user_id
 * @property string $platform
 * @property string $request_method
 * @property string $request_path
 * @property string $response_time (in milliseconds)
 * @property string $ip_address
 * @property string $memory_usage (in megabytes)
 */
class ApplicationMonitoring extends Model
{
    protected $table = 'application_monitoring';

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        'user_id',
        'platform',
        'request_method',
        'request_path',
        'response_time',
        'ip_address',
        'memory_usage',
    ];
}
