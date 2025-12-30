<?php

namespace App\Http\Controllers\NotificationSetting;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\NotificationSetting\NotificationSettingUpdateRequest;
use App\Repositories\NotificationSetting\NotificationSettingRepositoryInterface;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OAA;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class NotificationSettingController extends Controller
{
    use ResponseHelper;

    public function __construct(protected NotificationSettingRepositoryInterface $repository) {}

    #[OAA\Post(
        path: '/api/notification-settings',
        summary: 'Update Notification Setting',
        security: [['bearer' => []]],
        requestBody: new OAA\RequestBody(
            description: 'Notification Setting Update Request',
            required: true,
            content: new OAA\JsonContent(ref: '#/components/schemas/NotificationSettingUpdateRequest')
        ),
        tags: ['Notification Setting'],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Successful'
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_FORBIDDEN,
                description: 'Forbidden Error',
                content: new OAA\JsonContent(ref: '#/components/schemas/Forbidden')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized Error',
                content: new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated')
            ),
        ]
    )]
    public function update(NotificationSettingUpdateRequest $request): JsonResponse
    {
        return $this->responseCreated($this->repository->updateNotification($request->all()));
    }
}
