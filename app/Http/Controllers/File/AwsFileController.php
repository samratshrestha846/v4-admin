<?php

namespace App\Http\Controllers\File;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\File\AwsFilePathRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use OpenApi\Annotations as OA;

class AwsFileController extends Controller
{
    use ResponseHelper;

    /**
     * Show Customer List
     *
     * @OA\Get(
     *     path="/api/file-paths",
     *     tags={"File"},
     *     security={{"bearer":{}}},
     *
     *     @OA\Parameter(
     *         name="file_path",
     *         description="File path",
     *         in="query",
     *         required=true,
     *
     *         @OA\Schema(
     *             type="string"
     *         ),
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_OK,
     *         description="Successful",
     *
     *           @OA\JsonContent(
     *
     *               @OA\Property (property="status", type="string", description="Status", title="Status"),
     *               @OA\Property (property="message", type="string", description="Message", title="Message"),
     *               @OA\Property (property="data", type="object",
     *                  @OA\Property(property="url", type="string", description="tempory path from the private s3 bucket")
     *          ),
     *        ),
     *
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNAUTHORIZED,
     *         description="Unauthorized Error",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Unauthenticated")
     *     ),
     *
     *     @OA\Response(
     *         response=\Illuminate\Http\Response::HTTP_UNPROCESSABLE_ENTITY,
     *         description="Validation failed, unprocessable entity",
     *
     *         @OA\JsonContent(ref="#/components/schemas/UnprocessableEntity")
     *     ),
     * )
     */
    public function getAwsTemporaryFileUrl(AwsFilePathRequest $request): JsonResponse
    {
        return $this->responseOk([
            'url' => Storage::disk('s3')->temporaryUrl($request->input('file_path'), now()->addDays(5)),
        ]);
    }
}
