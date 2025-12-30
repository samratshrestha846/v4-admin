<?php

namespace App\Repositories\Tag;

use App\Constants\TagTypes;
use App\Repositories\BaseRepository;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Tags\Tag;

class TagRepository extends BaseRepository implements TagInterface
{
    public function __construct(Tag $model)
    {
        parent::__construct($model);
    }

    public function getList(Request $request): Collection|LengthAwarePaginator
    {
        $model = $this->model->orderBy('id', 'desc');
        if ($request->has('search')) {
            $model = $model->where('name', 'like', "%$request->search%");
        }
        if ($request->has('type')) {
            $model = $model->where('type', $request->type);
        }
        if ($request->has('page')) {
            return $model->paginate();
        }

        return $model->get();
    }

    /**
     * Create Tag
     *
     * @throws Exception
     */
    public function create(Request $request): Tag
    {
        DB::beginTransaction();
        try {
            $tag = $this->model->findOrCreate($request->name, $request->type);
            DB::commit();

            return $tag;
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * @param  int  $id
     */
    public function getById($id): Tag
    {
        return $this->model->findorfail($id);
    }

    /**
     * @param  int  $id
     *
     * @throws Exception
     */
    public function update(Request $request, $id): Tag
    {
        DB::beginTransaction();
        try {
            $tag = $this->model->find($id);
            $tag->update([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'type' => $request->type,
            ]);
            DB::commit();

            return $tag;
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * @throws Exception
     */
    public function delete($id): bool
    {
        DB::beginTransaction();
        try {
            $model = $this->model->findOrFail($id);
            $model->delete();
            DB::commit();

            return true;
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Get Types
     *
     * @return array
     */
    public function getTagTypes()
    {
        return TagTypes::TAGTYPES;
    }
}
