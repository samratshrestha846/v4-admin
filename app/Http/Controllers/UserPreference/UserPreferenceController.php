<?php

namespace App\Http\Controllers\UserPreference;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserPreference\UserPreferenceUpdateRequest;
use App\Repositories\UserPreference\UserPreferenceInterface;
use App\Traits\ResponseTrait;
use Illuminate\Http\JsonResponse;

class UserPreferenceController extends Controller
{
    use ResponseTrait;

    protected UserPreferenceInterface $userPreferenceInterface;

    public function __construct(UserPreferenceInterface $userPreferenceInterface)
    {
        $this->userPreferenceInterface = $userPreferenceInterface;
    }

    /**
     * Update User Preference
     *
     * @OA\Post(
     *     path="/api/users/{user_id}/user-preferences",
     *     tags={"User Preference"},
     *     security={{"bearer":{}}},
     *     summary="Update User Preference",
     *
     *     @OA\Parameter(
     *         name="user_id",
     *         in="path",
     *         description="User ID",
     *         required=true,
     *
     *         @OA\Schema(type="integer"),
     *     ),
     *
     *     @OA\RequestBody(
     *         required=true,
     *         description="Update User Preference",
     *
     *         @OA\JsonContent(
     *             required={"preferences"},
     *
     *             @OA\Property(
     *                 property="preferences",
     *                 type="array",
     *
     *                 @OA\Items(
     *                     type="object",
     *                     required={"key", "value"},
     *
     *                     @OA\Property(property="key", type="string", example="mfa"),
     *                     @OA\Property(property="value", type="string", enum={"enabled", "disabled"}, example="enabled"),
     *                 ),
     *             ),
     *         ),
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Successful"
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server Error"
     *     ),
     * )
     */
    public function update(UserPreferenceUpdateRequest $request, $userId): JsonResponse
    {
        return $this->responseOk($this->userPreferenceInterface->update($request->get('preferences'), $userId));
    }
}
