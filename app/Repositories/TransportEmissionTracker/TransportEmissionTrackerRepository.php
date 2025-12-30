<?php

namespace App\Repositories\TransportEmissionTracker;

use App\Models\TransportEmission;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Modules\Site\Http\Controllers\TransportEmissionTracker;

class TransportEmissionTrackerRepository implements TransportEmissionTrackerInterface
{
    public function __construct(protected TransportEmissionTracker $model, protected TransportEmission $transportEmission) {}

    public function index(Request $request, $id): LengthAwarePaginator
    {
        $model = $this->model->newQuery();
        $model->where('site_id', $id)
            ->with(['site', 'transportEmission', 'supplement'])
            ->orderBy('id', 'desc');

        return $model->paginate(10);
    }

    public function store(Request $request, $id): TransportEmissionTracker
    {
        $model = $this->model;
        $attributes = $request->only(['supplement_id', 'date_refilled', 'batch_number', 'amount_refilled']);
        $attributes['associated_transport'] = $this->createTransportEmissionJson($request);
        $attributes['site_id'] = $id;

        return $model->create($attributes);
    }

    public function update(Request $request, $id, $trackerId): ?TransportEmissionTracker
    {
        $model = $this->model->findOrFail($trackerId);
        if ($model && $model->site_id === $id) {
            $attributes = $request->only(['supplement_id', 'date_refilled', 'batch_number', 'amount_refilled']);
            $attributes['associated_transport'] = $this->createTransportEmissionJson($request);
            $model->update($attributes);

            return $model;
        }

        return null;
    }

    public function createTransportEmissionJson(Request $request): array
    {
        $transportEmission = $request->only('transport_emission_id');
        $transportEmissionArray = [];
        foreach ($transportEmission['transport_emission_id'] as $key => $value) {
            $transportEmissionArray[] = $this->transportEmission->where('id', $value)->get();
        }

        return $transportEmissionArray;
    }
}
