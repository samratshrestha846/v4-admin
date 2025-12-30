<?php

namespace App\Models;

use App\Constants\Constants;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @Nutridose
 */
class Nutridose extends Model
{
    use HasFactory;

    protected $table = 'nutridoses';

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;
}
