<?php

namespace App\Repositories\News;

use App\Http\Requests\News\NewsCreateRequest;
use App\Http\Requests\News\NewsUpdateRequest;
use App\Models\News;
use App\Repositories\BaseRepository;
use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Http\Request;

/**
 * @NewsRepository
 */
class NewsRepository extends BaseRepository implements NewsInterface
{
    public function __construct(News $model)
    {
        parent::__construct($model);
    }

    public function getAll(Request $request): Paginator
    {
        $model = $this->model->newQuery();

        if ($request->has('search') && ! empty($request->get('search'))) {
            $model->where('title', 'like', '%'.$request->get('search').'%')
                ->orWhere('content', 'like', '%'.$request->get('search').'%');
        }

        if ($request->has('is_published') && $request->get('is_published') !== '') {
            $model->where('is_published', $request->get('is_published'));
        }

        return $model->orderBy('id', 'desc')->paginate();
    }

    /**
     * @return mixed
     */
    public function store(NewsCreateRequest $request)
    {
        $attributes = $request->all();
        $attributes['created_by'] = auth()->user()->id;

        if ($request->hasFile('image')) {
            $attributes['image'] = $request->file('image')->store('news', 's3');
        }

        return $this->model->newQuery()->create($attributes);
    }

    /**
     * @param  Request  $request
     * @return mixed
     */
    public function update(NewsUpdateRequest $request, $id)
    {
        $attributes = $request->except(['_method', '_token']);

        if ($request->hasFile('image')) {
            $attributes['image'] = $request->file('image')->store('news', 's3');
        }

        $this->model->where('id', $id)->update($attributes);

        return $this->model->find($id);
    }

    /**
     * @return mixed
     */
    public function destroy($id)
    {
        return $this->model->newQuery()->where('id', $id)->delete();
    }
}
