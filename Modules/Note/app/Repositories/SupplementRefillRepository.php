<?php

namespace Modules\Note\Repositories;

use App\Repositories\BaseDBRepository;
use Illuminate\Database\Eloquent\Model;
use Modules\Note\Models\SupplementRefill;

class SupplementRefillRepository extends BaseDBRepository implements SupplementRefillRepositoryInterface
{
    protected function model(): Model
    {
        return new SupplementRefill;
    }
}
