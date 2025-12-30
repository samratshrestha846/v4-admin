<?php

namespace App\Repositories;

use Closure;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Interface BaseRepositoryInterface
 */
interface BaseDBRepositoryInterface
{
    public function getAll(?Closure $closure = null, CriteriaInterface ...$criterias): Collection;

    public function getPaginated(int $pageSize, ?Closure $closure = null, CriteriaInterface ...$criterias): LengthAwarePaginator;

    public function getById(int $id): Model;

    public function getFirstByKey(string $key, $value, ?Closure $closure = null): Model;

    public function getAllByKey(string $key, $value, ?Closure $closure = null): Collection;

    public function create(array $data): Model;

    public function update(array $data, int|string $id): Model;

    public function delete(int|string $id): void;

    public function count(?Closure $closure = null): int;

    public function sum(string $columnName, ?Closure $closure = null): int|float;
}
