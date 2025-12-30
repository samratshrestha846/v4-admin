<?php

namespace App\Repositories;

use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Interface BaseRepositoryInterface
 */
interface BaseRepositoryInterface
{
    public function getAll(Request $request): Paginator;

    public function getById(int $id): Model;
}
