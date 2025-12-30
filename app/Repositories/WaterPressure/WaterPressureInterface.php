<?php

namespace App\Repositories\WaterPressure;

use App\Models\WaterPressure;
use App\Repositories\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

interface WaterPressureInterface extends BaseRepositoryInterface
{
    public function getList(Request $request): Collection;

    public function create(Request $request): WaterPressure;

    public function update(Request $request, $id): WaterPressure;

    public function getDetail(Request $request, $id): WaterPressure;
}
