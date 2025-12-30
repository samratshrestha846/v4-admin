<?php

namespace App\Repositories\TankSetting;

use App\Models\TankSetting;
use App\Repositories\BaseDBRepository;
use Illuminate\Database\Eloquent\Model;

class TankSettingRepository extends BaseDBRepository implements TankSettingInterface
{
    protected function model(): Model
    {
        return new TankSetting;
    }
}
