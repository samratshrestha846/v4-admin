<?php

namespace App\Models;

use App\Constants\Constants;
use App\Models\Concerns\ColumnConstants\LabSampleTypeColumnConstant;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @LabSampleType
 *
 * @property int $id
 * @property string $name
 * @property string $test_types
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 */
class LabSampleType extends Model implements LabSampleTypeColumnConstant
{
    protected $fillable = [
        self::NAME,
        self::TEST_TYPES,
    ];

    protected $casts = [
        self::TEST_TYPES => 'array',
    ];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    public function labTestParams(): HasMany
    {
        return $this->hasMany(LabTestParam::class);
    }
}
