<?php

namespace App\Models\Supplement;

use App\Constants\DBTables;
use App\Models\Concerns\ColumnConstants\Supplement\SupplementNutrientColumnConstantInterface;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SupplementNutrient extends Model implements SupplementNutrientColumnConstantInterface
{
    protected $table = DBTables::SUPPLEMENT_NUTRIENTS;

    protected $fillable = [self::NAME, self::IS_METHANE_REDUCER, self::METHANE_REDUCING_FACTOR];

    protected $casts = [self::IS_METHANE_REDUCER => 'boolean'];

    protected function name(): Attribute
    {
        return Attribute::make(
            set: fn ($value) => Str::snake($value),
        );
    }
}
