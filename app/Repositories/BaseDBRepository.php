<?php

namespace App\Repositories;

use Closure;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Class BaseRepository
 */
abstract class BaseDBRepository implements BaseDBRepositoryInterface
{
    public function getAll(?Closure $closure = null, CriteriaInterface ...$criterias): Collection
    {
        $query = $this->model()->newQuery();
        if ($closure instanceof Closure) {
            $closure($query);
        }
        $this->applyCriterias($query, $criterias);

        return $query->get();
    }

    abstract protected function model(): Model;

    protected function applyCriterias($query, array $criterias): void
    {
        foreach ($criterias as $criteria) {
            $criteria->apply($query);
        }
    }

    public function getPaginated(
        int $pageSize,
        ?Closure $closure = null,
        CriteriaInterface ...$criterias
    ): LengthAwarePaginator {
        $query = $this->model()->newQuery();
        if ($closure instanceof Closure) {
            $closure($query);
        }
        $this->applyCriterias($query, $criterias);

        return $query->paginate($pageSize);
    }

    public function getAllByKey(string $key, $value, ?Closure $closure = null): Collection
    {
        $query = $this->model()->newQuery()->where($key, $value);
        if ($closure) {
            $closure($query);
        }

        return $query->get();
    }

    public function getFirstByKey(string $key, $value, ?Closure $closure = null): Model
    {
        $query = $this->model()->newQuery()->where($key, $value);
        if ($closure) {
            $closure($query);
        }

        return $query->firstOrFail();
    }

    public function create(array $data): Model
    {
        return $this->model()->newQuery()->create($data);
    }

    public function update(array $data, int|string $id): Model
    {
        $model = $this->getById($id);
        $model->fill($data);
        $model->save();

        return $model;
    }

    public function getById(int $id): Model
    {
        return $this->model()->newQuery()->findOrFail($id);
    }

    public function delete(int|string $id): void
    {
        $this->getById($id)->delete();
    }

    public function count(?Closure $closure = null): int
    {
        $query = $this->model()->newQuery();
        if ($closure instanceof Closure) {
            $closure($query);
        }

        return $query->count();
    }

    public function sum(string $columnName, ?Closure $closure = null): int|float
    {
        $query = $this->model()->newQuery();
        if ($closure instanceof Closure) {
            $closure($query);
        }

        return $query->sum($columnName);
    }
}
