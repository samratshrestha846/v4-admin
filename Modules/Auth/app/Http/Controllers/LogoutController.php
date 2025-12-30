<?php

declare(strict_types=1);

namespace Modules\Auth\Http\Controllers;

use App\Concerns\Response\ResponseHelper;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Laravel\Passport\RefreshTokenRepository;
use OpenApi\Attributes as OAA;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class LogoutController extends Controller
{
    use ResponseHelper;

    #[OAA\Post(
        path: '/api/logout',
        security: [['bearer' => []]],
        tags: ['Authentication'],
        responses: [
            new OAA\Response(
                response: ResponseAlias::HTTP_OK,
                description: 'Successful'
            ),
            new OAA\Response(
                response: ResponseAlias::HTTP_UNAUTHORIZED,
                description: 'Unauthorized'
            ),
        ]
    )]
    public function logout(Request $request): JsonResponse
    {
        try {
            DB::beginTransaction();

            $user = $request->user();

            if (! $user && ! $user->token()) {
                return $this->responseUnAuthorize();
            }

            $user->token()->revoke();
            app(RefreshTokenRepository::class)->revokeRefreshTokensByAccessTokenId($user->token()->id);

            DB::commit();

            return $this->responseOk(['message' => 'Logged out successfully'])
                ->withCookie(Cookie::forget('refreshToken'))
                ->withCookie(Cookie::forget('accessToken'));
        } catch (Exception $e) {
            DB::rollBack();

            return $this->responseServerError();
        }
    }
}
