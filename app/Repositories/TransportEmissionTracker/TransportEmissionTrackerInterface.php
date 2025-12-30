<?php

namespace App\Repositories\TransportEmissionTracker;

use Illuminate\Http\Request;

interface TransportEmissionTrackerInterface
{
    public function index(Request $request, $id);

    public function store(Request $request, $id);

    public function update(Request $request, $id, $trackerId);
}
