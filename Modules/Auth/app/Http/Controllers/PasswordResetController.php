<?php

declare(strict_types=1);

namespace Modules\Auth\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Exceptions\PasswordResetTokenExpired;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Modules\Auth\Events\ForcePasswordReset;
use Modules\Auth\Events\ForgotPassword;
use Modules\Auth\Http\Requests\Password\ResetPasswordRequest;
use Modules\Auth\Models\Concerns\ColumnConstants\PasswordResetColumnConstant;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use Modules\Auth\Models\PasswordReset;
use Modules\Auth\Models\User;
use Modules\Auth\Services\RequestServices\ForgotPasswordRequestService;
use OpenApi\Attributes as OAA;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class PasswordResetController extends Controller
{
    use ResponseHelper;

    public function __construct(private ForgotPasswordRequestService $forgotPasswordRequestService) {}

    #[OAA\Post(
        path: '/api/users/{id}/password/reset',
        description: 'Allows an admin or authorized user to forcefully reset a user’s password to a temporary one.
        The temporary password is sent to the user.',
        summary: 'Force Password Reset',
        security: [['bearer' => []]],
        tags: ['Authentication'],
        parameters: [
            new OAA\Parameter(
                name: 'id',
                description: 'The ID of the user whose password is being reset.',
                in: 'path',
                required: true,
                schema: new OAA\Schema(type: 'integer', example: 123)
            ),
        ],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Password reset successfully.',
                content: new OAA\JsonContent(
                    properties: [
                        new OAA\Property(
                            property: 'message',
                            description: 'Operation success message.',
                            type: 'string',
                            example: 'Password reset successfully.'
                        ),
                        new OAA\Property(
                            property: 'data',
                            description: 'Any additional data returned (null in this case).',
                            type: 'null'
                        ),
                    ]
                )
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
            new OAA\Response(
                response: ResponseAlias::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Validation failed which is unprocessable entity',
                content: new OAA\JsonContent(ref: '#/components/schemas/UnprocessableEntity')
            ),
        ]
    )]
    public function forceReset(Request $request, $id): JsonResponse
    {
        /** @var User $user */
        $user = User::query()->findOrFail($id);
        $temporaryPassword = Str::random(10);
        $user->password = Hash::make($temporaryPassword);
        $user->save();

        ForcePasswordReset::dispatch($user->refresh(), $temporaryPassword);

        return $this->responseOk(null, 'Password reset successfully.');
    }

    #[OAA\Post(
        path: '/api/password/forget',
        description: 'Sends a password reset link to the provided email if the email is registered.',
        summary: 'Forgot Password',
        tags: ['Authentication'],
        parameters: [
            new OAA\Parameter(
                name: 'email',
                description: 'The email address of the user requesting a password reset.',
                in: 'query',
                required: true,
                schema: new OAA\Schema(type: 'string', format: 'email', example: 'user@example.com')
            ),
        ],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Password reset link sent successfully.',
                content: new OAA\JsonContent(
                    properties: [
                        new OAA\Property(
                            property: 'message',
                            description: 'Success message.',
                            type: 'string',
                            example: 'Password reset link sent successfully.'
                        ),
                    ]
                )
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
            new OAA\Response(
                response: ResponseAlias::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Validation failed which is unprocessable entity',
                content: new OAA\JsonContent(ref: '#/components/schemas/UnprocessableEntity')
            ),
        ]
    )]
    public function forgotPassword(Request $request): JsonResponse
    {
        $email = $request->input(PasswordResetColumnConstant::EMAIL);
        $passwordResetObj = $this->forgotPasswordRequestService->forgotPassword($email);
        ForgotPassword::dispatch($passwordResetObj, $passwordResetObj->first_name);

        return $this->responseOk(null, 'Password reset successfully.');
    }

    #[OAA\Post(
        path: '/api/password/reset',
        description: 'Resets the user password using the provided email, token, and new password.',
        summary: 'Reset Password',
        requestBody: new OAA\RequestBody(
            description: 'Request a password reset link',
            content: new OAA\JsonContent(ref: '#/components/schemas/ResetPasswordRequest')
        ),
        tags: ['Authentication'],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Password reset successfully.',
                content: new OAA\JsonContent(
                    properties: [
                        new OAA\Property(
                            property: 'message',
                            description: 'Success message.',
                            type: 'string',
                            example: 'Password reset successfully.'
                        ),
                    ]
                )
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
            new OAA\Response(
                response: ResponseAlias::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Validation failed which is unprocessable entity',
                content: new OAA\JsonContent(ref: '#/components/schemas/UnprocessableEntity')
            ),
        ]
    )]
    public function reset(ResetPasswordRequest $request): JsonResponse
    {
        $passwordReset = $this->validResetRequest(
            (string) $request->input(PasswordResetColumnConstant::EMAIL),
            (string) $request->input(PasswordResetColumnConstant::TOKEN)
        );

        $this->resetUserPassword($passwordReset, (string) $request->input(UserColumnConstant::PASSWORD));

        PasswordReset::query()
            ->where(PasswordResetColumnConstant::EMAIL, $request->input(PasswordResetColumnConstant::EMAIL))
            ->delete();

        return $this->responseOk(null, 'Password reset successfully.');
    }

    #[OAA\Post(
        path: '/api/services/forgot-password',
        description: 'Sends a password reset link to the provided email if the email is registered.',
        summary: 'Forgot Password',
        tags: ['Authentication'],
        security: [['bearer' => []]],
        parameters: [
            new OAA\Parameter(
                name: 'email',
                description: 'The email address of the user requesting a password reset.',
                in: 'query',
                required: true,
                schema: new OAA\Schema(type: 'string', format: 'email', example: 'user@example.com')
            ),
        ],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Password reset link sent successfully.',
                content: new OAA\JsonContent(
                    properties: [
                        new OAA\Property(
                            property: 'message',
                            description: 'Success message.',
                            type: 'string',
                            example: 'Password reset link sent successfully.'
                        ),
                    ]
                )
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
            new OAA\Response(
                response: ResponseAlias::HTTP_UNPROCESSABLE_ENTITY,
                description: 'Validation failed which is unprocessable entity',
                content: new OAA\JsonContent(ref: '#/components/schemas/UnprocessableEntity')
            ),
        ]
    )]
    public function forgotPasswordM2M(Request $request): JsonResponse
    {
        $email = $request->input(PasswordResetColumnConstant::EMAIL);
        $passwordResetObj = $this->forgotPasswordRequestService->forgotPassword($email);

        return $this->responseOk($passwordResetObj, 'Password reset successfully.');
    }

    protected function validResetRequest(string $email, string $token): PasswordReset
    {
        $passwordRequest = PasswordReset::query()
            ->where(PasswordResetColumnConstant::EMAIL, $email)
            ->where(PasswordResetColumnConstant::TOKEN, $token)
            ->first();

        if (! $passwordRequest) {
            throw new PasswordResetTokenExpired('Password reset link is invalid or has already been used.');
        }

        if ($this->isTokenExpired($passwordRequest)) {
            throw new PasswordResetTokenExpired('Password reset token has expired.');
        }

        return $passwordRequest;
    }

    protected function isTokenExpired($passwordRequest): bool
    {
        $created = Carbon::parse($passwordRequest->created_at);
        $expireDate = $created->addDay();

        return now()->greaterThan($expireDate);
    }

    protected function resetUserPassword(PasswordReset $passwordReset, string $password): void
    {
        $user = User::query()
            ->where(UserColumnConstant::EMAIL, $passwordReset->email)
            ->firstOrFail();

        $user->password = Hash::make($password);
        $user->save();
    }
}
