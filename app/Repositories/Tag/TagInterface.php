<?php

namespace App\Repositories\Tag;

use App\Repositories\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\Tags\Tag;

interface TagInterface extends BaseRepositoryInterface
{
    public function getList(Request $request): Collection|LengthAwarePaginator;

    public function create(Request $request): Tag;

    /**
     * @param  int  $id
     */
    public function getById($id): Tag;

    /**
     * @param  int  $id
     */
    public function update(Request $request, $id): Tag;

    public function delete($id): bool;

    /**
     * @return array
     */
    public function getTagTypes();
}
