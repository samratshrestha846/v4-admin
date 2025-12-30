<?php

namespace Modules\Site\Repositories\Site\V2;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Modules\Site\Models\Site;

class SiteRepository
{
    public function __construct(protected Site $site) {}

    public function searchModel(Request $request, $model): Builder
    {
        if ($request->filled('search')) {
            $model = $model->where('name', 'like', '%'.$request->search.'%')
                ->orWhere('site_number', 'like', '%'.$request->search.'%')
                ->orWhereHas('device', function ($query) use ($request) {
                    $query->where('serial_number', 'like', '%'.$request->search.'%');
                });
        }

        return $model;
    }

    public function sortModel($request, $model): Builder
    {
        if ($request->filled('sort')) {
            $sort = $this->resolveSortParameter($request->get('sort'));
            $model = $model->orderBy($sort, $request->get('direction', 'desc'));
        } else {
            if (! $direction = $request->get('direction')) {
                $direction = 'desc';
            }
            $model = $model->orderBy('sites.id', $direction);
        }

        return $model;
    }

    private function resolveSortParameter(string $data): string
    {
        if (str_contains($data, '.')) {
            $explode = explode('.', $data);
            $explode[0] = $this->site->relationMapping[$explode[0]] ?? $explode[0];
            $explode[1] = $this->site->relationMapping[$explode[1]] ?? $explode[1];

            return $explode[0].'.'.$explode[1];
        } else {
            return $this->site->relationMapping[$data] ?? $data;
        }
    }
}
