<?php

namespace App\Models;

use App\Constants\Constants;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @LabTestParam
 *
 * @property int $id
 * @property int $lab_sample_type_id
 * @property string $test_type
 * @property string $params
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 */
class LabTestParam extends Model
{
    use HasFactory;

    protected $fillable = [
        'lab_sample_type_id',
        'test_type',
        'params',
    ];

    protected $casts = [
        'params' => 'array',
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    public function labSampleType(): BelongsTo
    {
        return $this->belongsTo(LabSampleType::class);
    }
}
