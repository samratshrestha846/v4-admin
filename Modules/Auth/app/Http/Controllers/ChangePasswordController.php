<?php

declare(strict_types=1);

namespace Modules\Auth\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Constants\Status;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Modules\Auth\Http\Requests\Password\PasswordChangeRequest;
use Modules\Auth\Http\Requests\Password\PasswordRequest;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use Modules\Auth\Models\User;
use OpenApi\Attributes as OAA;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

/**
 * @ChangePasswordController
 */
class ChangePasswordController extends Controller
{
    use ResponseHelper;

    #[OAA\Post(
        path: '/api/password/change',
        description: 'Allows an authenticated user to securely change their password by providing the old password 
        and a new password that meets the required criteria.',
        summary: 'Change user password securely',
        security: [['bearer' => []]],
        requestBody: new OAA\RequestBody(
            description: 'Request to change the user password.',
            required: true,
            content: new OAA\JsonContent(ref: '#/components/schemas/PasswordUpdateRequest')
        ),
        tags: ['Authentication'],
        responses: [
            new OAA\Response(
                response: 200,
                description: 'Password changed successfully.',
                content: new OAA\JsonContent(
                    properties: [
                        new OAA\Property(
                            property: 'success',
                            description: 'Indicates whether the operation was successful.',
                            type: 'boolean',
                            example: true
                        ),
                    ],
                    type: 'object'
                )
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Validation failed which is unprocessable entity',
                content: new OAA\JsonContent(ref: '#/components/schemas/UnprocessableEntity')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized Error',
                content: [new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated')]
            ),
        ]
    )]
    public function change(PasswordChangeRequest $request): JsonResponse
    {
        try {
            /** @var User $user */
            $user = Auth::user();
            $user->password = Hash::make($request->input('password'));
            $user->save();

            return $this->responseOk(true);
        } catch (Exception $exception) {
            return $this->responseOk($exception->getMessage());
        }
    }

    /**
     * @throws AuthenticationException
     */
    #[OAA\Post(
        path: '/api/change-password',
        description: 'Allows users to change their password by providing valid credentials.',
        summary: 'Change Password',
        requestBody: new OAA\RequestBody(
            required: true,
            content: new OAA\JsonContent(ref: '#/components/schemas/PasswordRequest')
        ),
        tags: ['Authentication'],
        responses: [
            new OAA\Response(
                response: 200,
                description: 'Password changed successfully',
                content: new OAA\JsonContent(
                    properties: [
                        new OAA\Property(
                            property: 'success',
                            type: 'boolean',
                            example: true
                        ),
                        new OAA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Password updated successfully.'
                        ),
                    ]
                )
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Validation failed which is unprocessable entity',
                content: new OAA\JsonContent(ref: '#/components/schemas/UnprocessableEntity')
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized Error',
                content: [new OAA\JsonContent(ref: '#/components/schemas/Unauthenticated')]
            ),
        ]
    )]
    public function changePassword(PasswordRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = User::query()
            ->where(UserColumnConstant::EMAIL, $request->input(UserColumnConstant::EMAIL))
            ->where(UserColumnConstant::STATUS, Status::ACTIVE)
            ->firstOrFail();

        if (! Hash::check($request->input('old_password'), $user->password)) {
            throw new AuthenticationException('The provided password does not match our records.');
        }

        $user->password = Hash::make($request->input(UserColumnConstant::PASSWORD));
        $user->save();

        return $this->responseOk(true);
    }
}
