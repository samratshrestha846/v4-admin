<?php

namespace App\Repositories\News;

use App\Http\Requests\News\NewsCreateRequest;
use App\Http\Requests\News\NewsUpdateRequest;
use Illuminate\Http\Request;

/**
 * @NewsInterface
 */
interface NewsInterface
{
    public function getAll(Request $request);

    public function store(NewsCreateRequest $request);

    /**
     * @return mixed
     */
    public function update(NewsUpdateRequest $request, $id);

    /**
     * @return mixed
     */
    public function destroy($id);
}
