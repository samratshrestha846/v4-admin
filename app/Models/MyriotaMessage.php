<?php

namespace App\Models;

use App\Constants\Constants;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MyriotaMessage extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->setCreatedAt($model->freshTimestamp());
        });
    }
}
