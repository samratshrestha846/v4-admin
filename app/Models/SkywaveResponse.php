<?php

namespace App\Models;

use App\Constants\Constants;
use Illuminate\Database\Eloquent\Model;

/**
 * @SkywaveResponse
 */
class SkywaveResponse extends Model
{
    protected $table = 'skywave_responses';

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;
}
