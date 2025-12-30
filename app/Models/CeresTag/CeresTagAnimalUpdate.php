<?php

namespace App\Models\CeresTag;

use App\Constants\DBTables;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @CeresTagAlert
 */
class CeresTagAnimalUpdate extends Model
{
    protected $table = DBTables::CERES_TAG_ANIMAL_UPDATES;

    protected $fillable = [
        'ceres_tag_id',
        'animal_tag_taken_off_at',
        'animal_tag_put_on_at',
    ];

    public function ceresTag(): BelongsTo
    {
        return $this->belongsTo(CeresTagDetail::class, 'ceres_tag_id', 'id');
    }
}
