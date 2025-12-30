<?php

namespace App\Http\Controllers\News;

use App\Http\Controllers\Controller;
use App\Http\Requests\News\NewsCreateRequest;
use App\Http\Requests\News\NewsUpdateRequest;
use App\Http\Resources\News\NewsResource;
use App\Repositories\News\NewsInterface;
use Illuminate\Http\Request;

/**
 * @NewsController
 */

/**
 * @OA\Schema (
 *      description="News Model",
 *      title="News model",
 *      schema="News",
 *      required={"title", "content"},
 *
 *      @OA\Xml(
 *          name="News"
 *      ),
 *
 *      @OA\Property (property="title", type="string", description="News Title", title="News Title"),
 *      @OA\Property (property="content", type="string", description="Content", title="Content" ),
 *      @OA\Property (property="is_published", type="number", description="News Status", title="News Status"),
 *      @OA\Property (property="published_on", type="string", description="Published Date", title="Published Date"),
 *      @OA\Property (property="url_link", type="string", description="URL Link", title="URL Link"),
 *      @OA\Property (property="_method", type="string", description="To be used when sending multipart/form data while update", title="_method"),
 * )
 */
class NewsController extends Controller
{
    public function __construct(protected NewsInterface $newsRepository) {}

    /**
     * Show News List
     *
     * @OA\Get (
     *     path="/api/news/",
     *     tags={"News"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *      name="search",
     *      description="Search News by title, content",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="string"
     *          ),
     *      ),
     *
     *      @OA\Parameter (
     *      name="is_published",
     *      description="Filter un/published news",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="string"
     *          ),
     *      ),
     *
     *     @OA\Parameter (
     *      name="page",
     *      description="Page Number",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="integer",
     *          minimum=1
     *          ),
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful"
     *    ),
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function index(Request $request)
    {
        $news = $this->newsRepository->getAll($request);

        return NewsResource::collection($news);
    }

    /**
     * @return NewsResource
     */

    /**
     * Create a News
     *
     * @OA\Post(
     *     path="/api/news",
     *     tags={"News"},
     *     security={{"bearer":{}}},
     *
     * @OA\RequestBody(
     *     request="AddNews",
     *     description="News object",
     *
     *     @OA\MediaType(
     *           mediaType="multipart/form-data",
     *
     *           @OA\Schema(
     *               allOf={
     *                  @OA\Schema(ref="#components/schemas/News"),
     *                  @OA\Schema(
     *
     *                       @OA\Property(
     *                           description="Image",
     *                           property="image",
     *                           type="string", format="binary",
     *                       )
     *                   )
     *               }
     *           )
     *       )
     *    ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull"
     *     ),
     *      @OA\Response(
     *         response=401,
     *         description="Unauthorized"
     *     ),
     * )
     */
    public function store(NewsCreateRequest $request)
    {
        $news = $this->newsRepository->store($request);

        return new NewsResource($news);
    }

    /**
     * @return NewsResource
     */
    /**
     * Show News Detail
     *
     * @OA\Get (
     *     path="/api/news/{id}",
     *     tags={"News"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *      name="id",
     *      description="ID of a news",
     *      in="path",
     *
     *      @OA\Schema(
     *          type="string"
     *          ),
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful"
     *    ),
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function show($id)
    {
        $news = $this->newsRepository->getById($id);

        return new NewsResource($news);
    }

    /**
     * @return NewsResource
     */

    /**
     * Update a News
     *
     * @OA\POST(
     *     path="/api/news/{id}",
     *     tags={"News"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *      name="id",
     *      description="News id",
     *      in="path",
     *
     *      @OA\Schema(
     *          type="integer",
     *          minimum=1
     *          ),
     *      ),
     *
     * @OA\RequestBody(
     *     request="AddNews",
     *     description="News object",
     *
     *     @OA\MediaType(
     *           mediaType="multipart/form-data",
     *
     *           @OA\Schema(
     *               allOf={
     *                  @OA\Schema(ref="#components/schemas/News"),
     *                  @OA\Schema(
     *
     *                       @OA\Property(
     *                           description="Image",
     *                           property="image",
     *                           type="string", format="binary",
     *                       )
     *                   )
     *               }
     *           )
     *       )
     *    ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull"
     *     ),
     *      @OA\Response(
     *         response=401,
     *         description="Unauthorized"
     *     ),
     * )
     */
    public function update(NewsUpdateRequest $request, $id)
    {
        $news = $this->newsRepository->update($request, $id);

        return new NewsResource($news);
    }

    /**
     * @return true
     */

    /**
     * Delete a News
     *
     * @OA\Delete  (
     *     path="/api/news/{id}",
     *     tags={"News"},
     *     security={{"bearer":{}}},
     *
     *      @OA\Parameter (
     *      name="id",
     *      description="ID of a news",
     *      in="path",
     *
     *      @OA\Schema(
     *          type="string"
     *          ),
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successful"
     *    ),
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function destroy($id)
    {
        $news = $this->newsRepository->destroy($id);

        return response()->json(['success' => true]);
    }
}
