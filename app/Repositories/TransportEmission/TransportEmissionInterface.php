<?php

namespace App\Repositories\TransportEmission;

use Illuminate\Http\Request;

interface TransportEmissionInterface
{
    public function index(Request $request);

    public function store(Request $request);

    public function update(Request $request, $id);
}
