<?php

namespace App\Concerns\DTO;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

interface RequestDTO
{
    public function fromRequest(Request|FormRequest $request): self;

    public function toArray(): array;
}
