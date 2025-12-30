<?php

namespace App\Models;

use App\Constants\DBTables;
use Illuminate\Database\Eloquent\Model;

class SwarmResponse extends Model
{
    protected $table = DBTables::SWARM_RESPONSES;
}
