<?php

namespace Modules\Note\Models;

use App\Enums\DatabaseConnection;
use App\Models\Site;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Note\Models\Enum\SupplementStatus;
use Modules\Note\Models\Enum\SupplementType;

/**
 * @Supplement
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string $status
 * @property array $tags
 * @property string $group
 * @property string $type
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 */
class Supplement extends Model
{
    protected $connection = DatabaseConnection::DIT_CONNECT->value;

    protected $table = 'supplements';

    protected $casts = [
        'status' => SupplementStatus::class,
        'tags' => 'array',
    ];

    protected $appends = ['unit'];

    public function getUnitAttribute(): string
    {
        if ($this->type === SupplementType::LIQUID->value) {
            return 'L';
        }

        return 'Kg';
    }

    public function createdBy(): BelongsTo
    {
        return $this->setConnection('auth_db')->belongsTo(User::class, 'created_by', 'id');
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class, 'site_id', 'id');
    }
}
