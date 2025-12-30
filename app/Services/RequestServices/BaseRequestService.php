<?php

namespace App\Services\RequestServices;

use App\Exceptions\CustomException;
use Closure;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;
use Illuminate\Support\Collection as DataCollection;
use Illuminate\Support\Facades\DB;

abstract class BaseRequestService
{
    public JsonResource $jsonResource;

    public function paginationToResource(
        LengthAwarePaginator $paginatedList,
    ): LengthAwarePaginator {
        /**
         * @psalm-suppress RawObjectIteration
         *
         * @var Collection $item
         */
        $items = collect([]);
        foreach ($paginatedList as &$item) {
            /** @var Model $resourceModel */
            $items->push($this->jsonResource->make($item));
        }
        $paginatedList->setCollection($items);

        return $paginatedList;
    }

    public function collectionToResource(
        Collection|DataCollection|array $collection,
        ?JsonResource $resource = null
    ): Collection|DataCollection|array {
        $newCollection = collect([]);
        foreach ($collection as $key => $item) {
            /** @psalm-suppress InvalidArgument */
            $newCollection->put($key, $resource ? $resource->make($item) : $this->jsonResource->make($item));
        }

        return $newCollection;
    }

    public function paginationItemsToResource(
        array|Collection $collection,
        ?JsonResource $resource = null
    ): DataCollection {
        $newCollect = collect();
        foreach ($collection as $key => $item) {
            /** @psalm-suppress InvalidArgument */
            $newCollect->put($key, $resource ? $resource->make($item) : $this->jsonResource->make($item));
        }

        return $newCollect;
    }

    public function toJsonResource(Model $model, ?JsonResource $jsonResource = null): JsonResource|Model
    {
        if ($jsonResource) {
            return $jsonResource->make($model);
        }

        return $this->jsonResource->make($model);
    }

    public function jsonResource(JsonResource $jsonResource): self
    {
        $this->jsonResource = $jsonResource;

        return $this;
    }

    public function dbTransaction(Closure $closure): mixed
    {
        DB::beginTransaction();
        try {
            $data = (object) $closure();

            DB::commit();

            return $data;
        } catch (QueryException $qe) {
            logger()->error($qe->getTraceAsString());
            DB::rollBack();
            $errorMessage = config('app.debug') && config('app.env') !== 'production' ?
                $qe->getMessage() : 'Unexpected error, please contact your service provider.';
            throw new CustomException(
                $errorMessage, Response::HTTP_INTERNAL_SERVER_ERROR
            );
        } catch (Exception $e) {
            logger()->error($e->getTraceAsString());
            DB::rollBack();
            throw new CustomException($e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
