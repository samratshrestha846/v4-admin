<?php

declare(strict_types=1);

namespace Modules\Site\Models;

use App\Constants\Constants;
use App\Enums\DatabaseConnection;
use App\Models\Site;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Auth\Models\User;

/**
 * @property int $id
 * @property int $site_id
 * @property int $user_id
 * @property string $type
 * @property string $detail
 * @property Carbon $created_at
 */
class SiteActivity extends Model
{
    protected $connection = DatabaseConnection::MYSQL->value;

    protected $table = 'site_activities';

    protected $fillable = [
        'site_id',
        'user_id',
        'forward_message_id',
        'type',
        'detail',
        'status',
        'forward_status',
    ];

    protected $casts = [
        'detail' => 'object',
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function user(): BelongsTo
    {
        return $this->setConnection('auth_db')
            ->belongsTo(User::class)->select('id', 'first_name', 'last_name', 'email');
    }
}
