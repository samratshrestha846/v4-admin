<?php

namespace App\Models;

use App\Constants\Constants;
use App\Constants\DBTables;
use App\Models\Concerns\ColumnConstants\LabColumnConstant;
use Illuminate\Database\Eloquent\Model;

class Lab extends Model implements LabColumnConstant
{
    protected $table = DBTables::LABS;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $fillable = [
        self::NAME,
        self::ADDRESS,
        self::CONTACT_PERSON,
        self::CONTACT_NUMBER,
        self::EMAIL,
        self::MAP_LINK,
    ];
}
