<?php

declare(strict_types=1);

namespace Modules\Device\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Exceptions\CustomException;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Modules\Device\Http\Requests\DoserUsage\DoserUsageUpdateRequest;
use Modules\Device\Services\DoserUsageRequestService;
use OpenApi\Attributes as OA;
use OpenApi\Attributes\JsonContent;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class DoserUsageController extends Controller
{
    use ResponseHelper;

    public function __construct(protected DoserUsageRequestService $requestService) {}

    /**
     * @throws CustomException
     */
    #[OA\Put(
        path: '/api/doser-usages/{id}',
        security: [['bearer' => []]],
        requestBody: new OA\RequestBody(
            description: 'Update Doser Usages request body',
            required: true,
            content: new OA\JsonContent(
                ref: '#/components/schemas/DoserUsageUpdateRequest'
            )
        ),
        tags: ['Doser Usages'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'ID of a Doser Usages',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Successful',
                content: [
                    new JsonContent(ref: '#/components/schemas/DoserUsageResource'),
                ]
            ),
            new OA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: [
                    new JsonContent(ref: '#/components/schemas/Forbidden'),
                ]
            ),
            new OA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized Error',
                content: [
                    new JsonContent(ref: '#/components/schemas/Unauthenticated'),
                ]
            ),
        ]
    )]
    public function update(DoserUsageUpdateRequest $request, $id): JsonResponse
    {
        return $this->responseOk($this->requestService->updateDoserUsage($request, (int) $id));
    }
}
