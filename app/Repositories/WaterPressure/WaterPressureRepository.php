<?php

namespace App\Repositories\WaterPressure;

use App\Models\WaterPressure;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Modules\Site\Models\Site;

class WaterPressureRepository extends BaseRepository implements WaterPressureInterface
{
    public function __construct(protected WaterPressure $waterPressure, protected Site $site)
    {
        parent::__construct($waterPressure);
    }

    public function getList(Request $request): Collection
    {
        $query = $this->site->newQuery();
        if ($request->filled('site_id')) {
            $query->where('id', $request->input('site_id'));
        }

        return $query->with('waterPressures')->orderByDesc('id')->get();
    }

    public function create(Request $request): WaterPressure
    {
        return $this->waterPressure->create($request->all());
    }

    public function update(Request $request, $id): WaterPressure
    {
        $waterPressure = $this->waterPressure->find($id);
        $waterPressure->update($request->all());

        return $waterPressure;
    }

    public function getDetail(Request $request, $id): WaterPressure
    {
        return $this->waterPressure->findOrFail($id);
    }
}
