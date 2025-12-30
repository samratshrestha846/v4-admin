<?php

namespace App\Models;

use App\Constants\DBTables;
use App\Models\Concerns\ColumnConstants\RainfallColumnConstant;
use Illuminate\Database\Eloquent\Model;

class Rainfall extends Model implements RainfallColumnConstant
{
    protected $table = DBTables::RAINFALLS;

    protected $fillable = [
        self::SITE_ID,
        self::DEVICE_ID,
        self::RAINFALL,
        self::DATE,
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];
}
