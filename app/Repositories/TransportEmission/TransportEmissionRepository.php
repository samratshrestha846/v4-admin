<?php

namespace App\Repositories\TransportEmission;

use App\Models\TransportEmission;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class TransportEmissionRepository implements TransportEmissionInterface
{
    public function __construct(protected TransportEmission $transportEmission) {}

    public function index(Request $request): LengthAwarePaginator
    {
        $model = $this->transportEmission->newQuery();

        if ($request->filled('search')) {
            $model->where('origin', 'like', '%'.$request->get('search').'%')
                ->orWhere('destination', 'like', '%'.$request->get('search').'%')
                ->orWhere('vehicle', 'like', '%'.$request->get('search').'%');
        }

        if (! $direction = $request->get('direction')) {
            $direction = 'desc';
        }

        if ($request->filled('sort')) {
            $sort = $request->get('sort');
            $model = $model->orderBy($sort, $direction);
        } else {
            $model = $model->orderBy('id', $direction);
        }

        return $model->paginate($request->get('per_page', 10));
    }

    public function store(Request $request)
    {
        return $this->transportEmission->create($request->all());
    }

    public function update(Request $request, $id)
    {
        $model = $this->transportEmission->findOrFail($id);
        $model->update($request->all());

        return $model;
    }
}
