<?php

namespace App\Models\Map;

use App\Constants\DBTables;
use App\Models\Concerns\ColumnConstants\Map\MapLayerColumnConstant;
use Illuminate\Database\Eloquent\Model;

class MapLayer extends Model implements MapLayerColumnConstant
{
    protected $table = DBTables::MAP_LAYERS;

    protected $connection = 'pgsql';

    protected $casts = [self::STYLE => 'json'];

    protected $fillable = [
        self::NAME,
        self::FEATURE_TYPE,
        self::LABEL_VISIBLE_LEVEL,
        self::VISIBLE_ZOOM_LEVEL,
        self::STYLE,
    ];
}
