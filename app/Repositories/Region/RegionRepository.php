<?php

namespace App\Repositories\Region;

use App\Models\Region;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

/**
 * @RegionRepository
 */
class RegionRepository extends BaseRepository
{
    public function __construct(Region $model)
    {
        parent::__construct($model);
    }

    public function getAllRegions(Request $request): Collection
    {
        return $this->model->orderBy('name')->get();
    }
}
