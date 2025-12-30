<?php

declare(strict_types=1);

namespace Modules\Auth\Http\Controllers;

use App\AppConstants;
use App\AwsWrapper;
use App\Concerns\Response\ResponseHelper;
use App\Constants\DBTables;
use App\Exceptions\BadCredentialException;
use App\Exceptions\BaseException;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Passport\Http\Controllers\AccessTokenController;
use Modules\Auth\Concern\Client\Token;
use Modules\Auth\Enums\Platform;
use Modules\Auth\Models\LoginPlatform;
use Modules\Auth\Models\User;
use Modules\Auth\Models\UserVerification;
use Modules\Auth\Notifications\SendMFACode;
use Modules\Auth\Repositories\LoginPlatform\LoginPlatformRepository;
use Modules\Auth\Repositories\User\UserRepository;
use Modules\Auth\Repositories\UserVerification\UserVerificationRepository;
use Modules\Auth\Services\LoginPlatform\LoginPlatformFactory;
use Modules\Auth\Services\LoginPlatform\LoginPlatformInterface;
use Modules\Auth\Services\OTPCodeVerification;
use Modules\Customer\Models\Concerns\ColumnConstants\CustomerPropertyColumnConstant;
use Modules\Horticulture\Models\UDoseAg;
use OpenApi\Annotations as OA;
use Psr\Http\Message\ServerRequestInterface;
use stdClass;

/**
 * @OA\Schema (
 *      description="Login Model",
 *      title="Login model",
 *      schema="Login",
 *      required={"username", "password"},
 *
 *      @OA\Xml(
 *          name="Login"
 *      ),
 *
 *      @OA\Property (property="username", type="string", description="Email", title="Email"),
 *      @OA\Property (property="password", type="string", description="Password", title="Password" )
 * )
 */
class LoginController extends Controller
{
    use ResponseHelper;

    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly LoginPlatformRepository $loginPlatformRepository,
        private readonly UserVerificationRepository $userVerificationRepository
    ) {}

    /**
     * @OA\Post(
     *     path="/api/login",
     *     tags={"Authentication"},
     *
     *     @OA\RequestBody(
     *      request="Login",
     *      description="Login API",
     *      required=true,
     *
     *       @OA\JsonContent(ref="#/components/schemas/Login")
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Success - Send OTP",
     *
     *      @OA\JsonContent(
     *
     *          @OA\Property (property="message", type="string", description="Message", title="Message Code"),
     *          @OA\Property (property="token", type="string", description="Random token", title="Random token"),
     *          example={"message": "verify_mfa", "token": "somerandomString"}
     *       ),
     *     ),
     *
     *      @OA\Response(
     *      response=201,
     *      description="Login Success - Send same http status code 200",
     *     ),
     *      @OA\Response(
     *         response=401,
     *         description="Unauthorized"
     *     ),
     * )
     */
    public function login(ServerRequestInterface $request): JsonResponse
    {
        $attributes = $request->getParsedBody();
        $user = $this->getValidUser($attributes);

        $loginPlatformType = LoginPlatformFactory::make($request);
        $loggingInPlatform = $loginPlatformType->getLoginPlatform();

        if (
            ! $this->isMFAEnabled($user) ||
            $this->hasLoggedInFromSameDeviceInLastThreeMonths($user, $loggingInPlatform)
        ) {
            $loggingInPlatform->user_id = $user->id;
            $loggingInPlatform->save();

            return $this->authenticateAndLogin($request, $attributes, $user, $loginPlatformType);
        }
        // generate OTP
        /** @var UserVerification $userVerification */
        $userVerification = $this->userVerificationRepository->create([
            'user_id' => $user->id,
            'code' => rand(100000, 999999),
            'token' => Str::random(32),
            'expires_at' => now()->addMinutes(15),
        ]);
        // send OTP via email or SMS
        $user->notify(new SendMFACode($userVerification));

        return $this->responseOk(
            data: [
                'code_context' => 'verify_mfa',
                'token' => $userVerification->token,
            ],
            message: 'Please verify the one-time code sent to your email.'
        );
    }

    protected function getValidUser(array $credentials): User
    {
        $user = $this->userRepository->getAuthenticatingUser($credentials['username']);
        if (! Hash::check($credentials['password'], $user->password)) {
            throw new BadCredentialException(trans('auth.incorrect_credential'));
        }
        $user->load('referrer');

        return $user;
    }

    public function isMFAEnabled(User $user): bool
    {
        return $user->preferences()->where('key', 'mfa')->where('value', 'enabled')->exists();
    }

    /**
     * @return bool
     */
    public function hasLoggedInFromSameDeviceInLastThreeMonths(User $user, LoginPlatform $loggingInPlatform)
    {
        /** @var LoginPlatform $prevLogin */
        $prevLogin = $this->loginPlatformRepository->findOneWhere([
            'user_id' => $user->id,
            'platform' => $loggingInPlatform->platform,
            'ip_address' => $loggingInPlatform->ip_address,
            'user_agent' => $loggingInPlatform->user_agent,
        ]);

        return ! is_null($prevLogin) && $prevLogin->created_at->diffInMonths(Carbon::now()) <= 3;
    }

    public function authenticateAndLogin(
        ServerRequestInterface $request,
        array $attributes,
        User $user,
        LoginPlatformInterface $loginPlatformType
    ) {
        $attributes += [
            'grant_type' => 'password',
            'client_id' => config('auth.client_id'),
            'client_secret' => config('auth.client_secret'),
            'username' => $user->email,
        ];

        $response = $this->getJwtTokenResponse($request, $attributes);

        return $loginPlatformType->sendResponse($user->toArray(), $response->access_token, $response->refresh_token);
    }

    /**
     * @return mixed
     */
    protected function getJwtTokenResponse(ServerRequestInterface $request, $attributes)
    {
        $request = $request->withParsedBody($attributes);
        $response = (App::make(AccessTokenController::class))->issueToken($request);

        return $this->parseResponse($response);
    }

    /**
     * @return mixed
     */
    protected function parseResponse($response)
    {
        return json_decode($response->getContent());
    }

    /**
     * @OA\Post(
     *     path="/api/cerestag/login",
     *     tags={"Authentication"},
     *
     *     @OA\RequestBody(
     *      request="Login",
     *      description="Login API",
     *      required=true,
     *
     *       @OA\JsonContent(ref="#/components/schemas/Login")
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Success - Send OTP",
     *
     *      @OA\JsonContent(
     *
     *          @OA\Property (property="message", type="string", description="Message", title="Message Code"),
     *          @OA\Property (property="token", type="string", description="Random token", title="Random token"),
     *          example={"message": "verify_mfa", "token": "somerandomString"}
     *       ),
     *     ),
     *
     *      @OA\Response(
     *      response=201,
     *      description="Login Success - Send same http status code 200",
     *     ),
     *      @OA\Response(
     *         response=401,
     *         description="Unauthorized"
     *     ),
     * )
     */
    public function ceresTagLogin(ServerRequestInterface $request): JsonResponse
    {
        $attributes = $request->getParsedBody();
        $user = $this->getValidUser($attributes);

        if (! $user->{'customer_id'}) {
            return $this->responseBadRequest('Invalid username and password provided');
        }

        $loginPlatformType = LoginPlatformFactory::make($request);
        $loggingInPlatform = $loginPlatformType->getLoginPlatform();

        $loggingInPlatform->user_id = $user->id;
        $loggingInPlatform->save();

        $response = $this->authenticateAndLogin($request, $attributes, $user, $loginPlatformType);

        DB::update(sprintf('UPDATE %s SET %s = UUID() WHERE %s = ?',
            DBTables::CUSTOMER_PROPERTIES, CustomerPropertyColumnConstant::CERESTAG_IDENTIFIER,
            CustomerPropertyColumnConstant::CUSTOMER_ID),
            [$user->{CustomerPropertyColumnConstant::CUSTOMER_ID}]);

        $awsWrapper = App::make(AwsWrapper::class);
        $awsWrapper->push(AppConstants::FETCH_CERESTAG_DATA, [], 180);

        return $response;
    }

    public function refreshToken(ServerRequestInterface $request): JsonResponse
    {
        $attributes = [
            'grant_type' => 'refresh_token',
            'client_id' => config('auth.client_id'),
            'client_secret' => config('auth.client_secret'),
        ];

        $loginPlatformType = LoginPlatformFactory::make($request);
        $attributes['refresh_token'] = $loginPlatformType->getRefreshToken($request);
        $response = $this->getJwtTokenResponse($request, $attributes);
        $user = $this->getUserFromToken($response->access_token);

        return $loginPlatformType->sendResponse($user->toArray(), $response->access_token, $response->refresh_token);
    }

    /**
     * @return mixed
     */
    protected function getUserFromToken($token)
    {
        $tokenParts = explode('.', $token);
        $tokenHeader = $tokenParts[1];
        $tokenHeaderJson = base64_decode($tokenHeader, true);
        $tokenHeaderArray = json_decode($tokenHeaderJson, true);
        $tokenId = $tokenHeaderArray['jti'];

        $user = Token::query()->find($tokenId)->user;

        return $user->load(['roles.permissions', 'permissions']);
    }

    /**
     * @return mixed
     */

    /**
     * @OA\Post(
     *     path="/api/login/one-time-code/{token}",
     *     tags={"Authentication"},
     *
     *     @OA\Parameter (
     *      name="token",
     *      description="Random Token",
     *      in="path",
     *
     *      @OA\Schema(
     *          type="string"
     *          ),
     *      ),
     *
     *     @OA\RequestBody(
     *      request="Verify OTP",
     *      description="OTP API",
     *      required=false,
     *
     *      @OA\JsonContent(
     *
     *          @OA\Property (property="code", type="string", description="OTP Code", title="OTP Code"),
     *          @OA\Property (property="email", type="string", description="User Email", title="User Email"),
     *          example={"code": "123456", "email": "admin@admin.com"}
     *       ),
     *      ),
     *
     *     @OA\Response(
     *      response=200,
     *      description="Verified and Login Success",
     *     ),
     *      @OA\Response(
     *         response=401,
     *         description="Unauthorized"
     *     ),
     * )
     */
    public function verifyOneTimeCode(ServerRequestInterface $request, string $token)
    {
        $attributes = $request->getParsedBody();
        $user = $this->userRepository->getAuthenticatingUser($attributes['email']);
        /** @var UserVerification $userVerification */
        $userVerification = $this->userVerificationRepository->findOneWhere([
            'token' => $token,
            'code' => $attributes['code'],
            'user_id' => $user->id,
        ]);

        if (is_null($userVerification)) {
            throw new BaseException('Invalid OTP', 'invalid_otp', '', 401);
        }

        if ($userVerification->expires_at->isPast()) {
            throw new BaseException('OTP Expired', 'otp_expired', '', 401);
        }

        $otpVerified = OTPCodeVerification::getInstance();
        $otpVerified->setIsVerified(true);

        $attributes['username'] = $user->email;
        $attributes['password'] = '123456';

        $userVerification->delete();
        $loginPlatformType = LoginPlatformFactory::make($request);
        $loggingInPlatform = $loginPlatformType->getLoginPlatform();
        $loggingInPlatform->user_id = $user->id;
        $loggingInPlatform->save();

        return $this->authenticateAndLogin($request, $attributes, $user, $loginPlatformType);
    }

    /**
     * @OA\Get(
     *     path="/api/auth/me",
     *     tags={"Authentication"},
     *
     *     @OA\Response(
     *      response=200,
     *      description="Verified and Login Success",
     *     ),
     *      @OA\Response(
     *         response=401,
     *         description="Unauthorized"
     *     ),
     * )
     */
    public function me(): JsonResponse
    {
        /** @var User $user */
        $user = auth()->user();
        $user->load(['roles' => function ($query) {
            $query->where('platform', Platform::UHUB->value);
        }, 'roles.permissions' => function ($query) {
            $query->where('platform', Platform::UHUB->value);
        }, 'permissions', 'customer', 'preferences', 'customerProperties']);

        return $this->responseOk($user);
    }

    /**
     * @OA\Get(
     *     path="/api/auth/multi-platform/me",
     *     tags={"Authentication"},
     *
     *     @OA\Response(
     *      response=200,
     *      description="Verified and Login Success",
     *     ),
     *      @OA\Response(
     *         response=401,
     *         description="Unauthorized"
     *     ),
     * )
     */
    public function multiPlatformMe(): JsonResponse
    {
        /** @var User $user */
        $user = auth()->user();
        $user->load(['roles', 'roles.permissions', 'permissions', 'customer', 'preferences', 'customerProperties', 'staff']);
        $userArray = $user->toArray();
        $groupedRoles = $user->roles->groupBy('platform')->toArray();

        $userArray['roles'] = $groupedRoles ?: new StdClass;
        $userArray['permissions'] = $user->permissions->groupBy(['platform'])->toArray() ?: new StdClass;
        $userArray['udose_ag_access'] = (bool) UDoseAg::where(UDoseAg::CUSTOMER_ID, $user->customer_id)->exists();
        if ($user->customer_id) {
            $userArray['subscribed_products'] = $user->customer?->subscribed_products;
        }

        return $this->responseOk($userArray);
    }
}
