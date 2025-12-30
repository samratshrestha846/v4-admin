<?php

namespace App\Http\Controllers\Tag;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tag\TagRequest;
use App\Http\Resources\Tag\TagResource;
use App\Repositories\Tag\TagInterface;
use Illuminate\Http\Request;

/**
 * @TagController
 */
class TagController extends Controller
{
    public function __construct(protected TagInterface $tagInterface) {}

    /**
     * Get Tags
     *
     * @return TagResource
     */
    /**
     * Get Tags
     *
     * @OA\Get (
     *     path="/api/tags",
     *     tags={"Tag"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="search",
     *     in="query",
     *     description="Search",
     *
     *      @OA\Schema(
     *          type="string"
     *      ),
     *     ),
     *
     *     @OA\Parameter (
     *      name="type",
     *      description="Enter type",
     *      in="query",
     *
     *      @OA\Schema(
     *          type="string",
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
        return TagResource::collection($this->tagInterface->getList($request));
    }

    /**
     * Store Tag
     *
     * @return TagResource
     */

    /**
     * Add Tags
     *
     * @OA\Post (
     *     path="/api/tags",
     *     tags={"Tag"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="name",
     *     in="query",
     *     description="Enter Tag Name",
     *     required=true,
     *
     *      @OA\Schema(
     *          type="string"
     *      ),
     *     ),
     *
     *     @OA\Parameter (
     *     name="type",
     *     in="query",
     *     required=true,
     *     description="Enter Tag Type",
     *
     *      @OA\Schema(
     *          type="string"
     *      ),
     *     ),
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
    public function store(TagRequest $request)
    {
        return new TagResource($this->tagInterface->create($request));
    }

    /**
     * Get Tag
     *
     * @param  int  $id
     * @return TagResource
     */
    /**
     * Get Tag
     *
     * @OA\Get (
     *     path="/api/tags/{id}",
     *     tags={"Tag"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="ID of a tag",
     *     required=true,
     *
     *      @OA\Schema(
     *          type="integer"
     *      ),
     *     ),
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
    public function show(Request $request, $id)
    {
        return new TagResource($this->tagInterface->getById($id));
    }

    /**
     * Update Tag
     *
     * @param  Request  $request
     * @param  int  $id
     * @return TagResource
     */
    /**
     * Update Tags
     *
     * @OA\Put (
     *     path="/api/tags/{id}",
     *     tags={"Tag"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="Enter Tag Id",
     *     required=true,
     *
     *      @OA\Schema(
     *          type="string"
     *      ),
     *     ),
     *
     *     @OA\Parameter (
     *     name="name",
     *     in="query",
     *     description="Enter Tag Name",
     *     required=true,
     *
     *      @OA\Schema(
     *          type="string"
     *      ),
     *     ),
     *
     *     @OA\Parameter (
     *     name="type",
     *     in="query",
     *     required=true,
     *     description="Enter Tag Type",
     *
     *      @OA\Schema(
     *          type="string"
     *      ),
     *     ),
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
    public function update(TagRequest $request, $id)
    {
        return new TagResource($this->tagInterface->update($request, $id));
    }

    /**
     * Delete Tag
     *
     * @param  int  $id
     * @return JsonResponse
     */
    /**
     * Delete Tag
     *
     * @OA\DELETE (
     *     path="/api/tags/{id}",
     *     tags={"Tag"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter (
     *     name="id",
     *     in="path",
     *     description="ID of a tag",
     *     required=true,
     *
     *      @OA\Schema(
     *          type="integer"
     *      ),
     *     ),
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
        return response()->json($this->tagInterface->delete($id));
    }

    /**
     * Get Tag Types
     *
     * @return array
     */
    /**
     * Get Tag Types
     *
     * @OA\Get (
     *     path="/api/tags/tag-types",
     *     tags={"Tag"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Response(
     *      response=200,
     *      description="Successfull"
     *    ),
     *    @OA\Response(
     *      response=500,
     *      description="Server Error"
     *    ),
     * )
     */
    public function getTagTypes()
    {
        return $this->tagInterface->getTagTypes();
    }
}
