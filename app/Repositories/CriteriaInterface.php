<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Builder;

interface CriteriaInterface
{
    public function apply(Builder $builder): Builder;
}
