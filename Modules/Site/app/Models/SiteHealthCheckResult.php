<?php

declare(strict_types=1);

namespace Modules\Site\Models;

use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use App\Models\Site;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @SiteHealthCheckResult
 */
class SiteHealthCheckResult extends Model
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = 'site_health_check_results';

    protected $casts = [
        'health_message' => 'array',
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class, 'site_id', 'id');
    }
}
