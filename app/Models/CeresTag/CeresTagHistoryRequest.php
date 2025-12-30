<?php

namespace App\Models\CeresTag;

use App\Constants\DBTables;
use Illuminate\Database\Eloquent\Model;

class CeresTagHistoryRequest extends Model
{
    protected $table = DBTables::CERES_TAG_HISTORY_REQUESTS;

    protected $casts = ['payload' => 'object'];
}
