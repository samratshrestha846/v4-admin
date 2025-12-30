<?php

declare(strict_types=1);

namespace Modules\Auth\Services;

use App\Constants\RoleConstants;
use App\Constants\Status;
use App\Enums\NotificationPreferenceEnum;
use App\Exceptions\CustomException;
use App\Models\NotificationSetting;
use App\Services\RequestServices\BaseRequestService;
use Exception;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection as IlluminateCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Modules\Auth\Concern\Logout\ExpireTokens;
use Modules\Auth\Enums\Platform;
use Modules\Auth\Events\UserCreated;
use Modules\Auth\Events\UserUpdated;
use Modules\Auth\Http\Requests\User\UserListRequestDTO;
use Modules\Auth\Http\Requests\User\UserProfileUpdateRequest;
use Modules\Auth\Http\Requests\User\UserRequestDTO;
use Modules\Auth\Http\Resources\User\UserResource;
use Modules\Auth\Models\Concerns\ColumnConstants\UserColumnConstant;
use Modules\Auth\Models\User;
use Modules\Auth\Repositories\User\UserRepositoryInterface;
use Modules\DITConnect\Http\Requests\Staff\StaffRequestDTO;
use Modules\DITConnect\Model\Staff;
use Spatie\Permission\Models\Role;

class UserRequestService extends BaseRequestService
{
    use ExpireTokens;

    public function __construct(private readonly UserRepositoryInterface $userRepository)
    {
        $this->jsonResource = new UserResource([]);
    }

    public function getList(UserListRequestDTO $userListRequestDTO): LengthAwarePaginator
    {
        return $this->paginationToResource(
            paginatedList: $this->userRepository->getPaginated(
                pageSize: $userListRequestDTO->pageSize,
                closure: function (Builder $builder) use ($userListRequestDTO) {
                    $builder->userId($userListRequestDTO->userId)
                        ->customerId($userListRequestDTO->customerId)
                        ->customerPropertyId($userListRequestDTO->customerPropertyId)
                        ->roleName($userListRequestDTO->roleId)
                        ->search($userListRequestDTO->search)
                        ->status($userListRequestDTO->status)
                        ->platform($userListRequestDTO->platform);
                },
            )
        );
    }

    public function getDropdownList(UserListRequestDTO $userListRequestDTO): Collection|array|IlluminateCollection
    {
        return $this->userRepository->getAll(function (Builder $builder) use ($userListRequestDTO) {
            $builder->select([
                UserColumnConstant::ID,
                UserColumnConstant::FIRST_NAME,
                UserColumnConstant::LAST_NAME,
                UserColumnConstant::EMAIL,
            ])
                ->userId($userListRequestDTO->userId)
                ->customerId($userListRequestDTO->customerId)
                ->roleName($userListRequestDTO->roleId)
                ->status($userListRequestDTO->status)
                ->platform($userListRequestDTO->platform);
        });
    }

    /**
     * @throws CustomException
     */
    public function updateStatus(Request $request, int $id)
    {
        $status = $request->boolean(UserColumnConstant::STATUS);

        return $this->dbTransaction(function () use ($id, $status) {
            /** @var User $user */
            $user = $this->userRepository->getById($id);
            $oldValue = clone $user;
            $user->status = (int) $status;
            $user->save();

            $staff = $user->staff;
            if ($staff) {
                $this->updateStaff($staff, (int) $status);
            }

            event(new UserUpdated($user, $oldValue));
            $this->revokeToken($user, $status);

            return $user;
        });
    }

    public function getById(int $id): Model|JsonResource
    {
        $authUser = Auth::user();
        $authUser->canAccessResource($id);

        $user = $this->userRepository->getById($id);

        $user->load([
            'notificationSettings',
            'customer',
            'roles',
            'preferences',
            'customerProperties',
            'staff',
        ]);

        if ($authUser->hasRole(RoleConstants::ROLE_SUPER_ADMIN)) {
            $user = $user->load([
                'roles.permissions',
                'permissions',
            ]);
            $user->permissions = $user->permissions->groupBy('platform');
        }

        if ($authUser->hasRole([RoleConstants::ROLE_SUPER_ADMIN, RoleConstants::ROLE_ADMIN])) {
            $user = $user->load([
                'log' => function ($query) use ($id) {
                    $query->with(['user'])
                        ->where('model_type', 'user')
                        ->where('type', 'note')
                        ->where('model_id', $id)
                        ->limit(3)
                        ->orderByDesc('id');
                },
            ]);
        }

        return $this->toJsonResource($user);
    }

    private function updateStaff($staff, $status): void
    {
        $staff->update([
            'status' => $status,
        ]);
    }

    /**
     * @throws CustomException
     */
    public function update(
        UserRequestDTO $userRequestDTO,
        ?StaffRequestDTO $staffRequestDTO,
        array $uhubRoleIds,
        ?array $ditConnectRoleIds,
        int $id
    ): Model|JsonResource {
        return $this->dbTransaction(
            function () use ($userRequestDTO, $staffRequestDTO, $uhubRoleIds, $ditConnectRoleIds, $id) {
                /** @var User $user */
                $user = $this->userRepository->getById($id);
                $oldValue = clone $user;
                $attributes = $userRequestDTO->toArray();

                if (is_null($staffRequestDTO)) {
                    $attributes[UserColumnConstant::PLATFORMS] = array_values(
                        array_filter(
                            $attributes[UserColumnConstant::PLATFORMS],
                            fn ($platform) => $platform !== Platform::DIT_CONNECT->value
                        )
                    );
                }
                $user->update($attributes);
                event(new UserUpdated($user, $oldValue));

                $this->updateDitConnectStaff($staffRequestDTO, $user, $ditConnectRoleIds);
                $user->syncRoles(array_merge($uhubRoleIds, $ditConnectRoleIds));

                return $user;
            }
        );
    }

    private function updateDitConnectStaff(?StaffRequestDTO $staffRequestDTO, $user, ?array $ditConnectRoleIds): void
    {
        try {
            if (! is_null($staffRequestDTO)) {
                $staff = Staff::query()->where('user_id', $user->id)->first();
                if ($staff) {
                    $staff->update($staffRequestDTO->toArray());
                } else {
                    $this->syncDitConnectStaff($staffRequestDTO, $user, $ditConnectRoleIds);
                }
            } else {
                Staff::query()->where('user_id', $user->id)->delete();
            }
        } catch (Exception $e) {
            throw new CustomException($e->getMessage());
        }
    }

    /**
     * @throws CustomException
     */
    private function syncDitConnectStaff(?StaffRequestDTO $ditConnectStaffData, $user, array $roleIds): void
    {
        try {
            if (! is_null($ditConnectStaffData)) {
                Staff::create($ditConnectStaffData->toArray() + ['user_id' => $user->id]);
                $user->assignRole($roleIds);
                $this->addDitConnectNotificationSettings($user);
            }
        } catch (Exception $e) {
            throw new CustomException($e->getMessage());
        }
    }

    /**
     * @throws CustomException
     */
    public function create(
        UserRequestDTO $userRequestDTO,
        array $roleIds,
        ?StaffRequestDTO $ditConnectStaffData = null,
        ?array $ditConnectRoleIds = [],
        ?string $password = null,
    ): Model|JsonResource {
        $temporaryPassword = $password ?: $this->generateTemporaryPassword();

        return $this->toJsonResource(
            $this->dbTransaction(
                function () use (
                    $temporaryPassword,
                    $userRequestDTO,
                    $roleIds,
                    $ditConnectStaffData,
                    $ditConnectRoleIds
                ) {
                    $attributes = array_merge(
                        $userRequestDTO->toArray(),
                        [UserColumnConstant::PASSWORD => bcrypt($temporaryPassword)]
                    );
                    $attributes[UserColumnConstant::FCM_TOPIC] = $this->getFcmTopic($attributes);
                    /** @var User $user */
                    $user = $this->userRepository->create($attributes);

                    event(new UserCreated($user, $roleIds, $temporaryPassword));
                    $this->syncDitConnectStaff($ditConnectStaffData, $user, $ditConnectRoleIds);

                    return $user;
                }
            )
        );
    }

    protected function generateTemporaryPassword(): string
    {
        return Str::random(10);
    }

    private function getFcmTopic(array $attribute): string
    {
        // update fcm topic
        $time = strtotime(Carbon::now()->toDateTimeString());

        return Str::slug($attribute['first_name'].'_'.$attribute['last_name'].'_'.$time);
    }

    /**
     * add notification related to internal staff
     */
    protected function addDitConnectNotificationSettings(User $user): void
    {
        $settings = [];
        foreach (NotificationSetting::settingsForDitStaff() as $notificationType) {
            $settings[] = [
                'user_id' => $user->id,
                'type' => $notificationType,
                'preference' => json_encode(NotificationPreferenceEnum::defaultValues()),
                'is_turned_on' => true,
                'created_at' => \Carbon\Carbon::now(),
                'updated_at' => \Carbon\Carbon::now(),
            ];
        }
        NotificationSetting::insert($settings);
    }

    private function revokeToken(User $user, bool $status): void
    {
        if ($status === (bool) Status::ACTIVE) {
            $this->expireTokens($user);
        }
    }

    public function updateProfilePicture(UserProfileUpdateRequest $request): User|Authenticatable|null
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->profile_picture) {
            if (Storage::disk('s3')->exists($user->profile_picture)) {
                Storage::disk('s3')->delete($user->profile_picture);
            }
        }

        $image = $request->file(UserColumnConstant::PROFILE_PICTURE);

        $filename = $image->hashName();

        $img = Image::make($image->getRealPath())->resize(150, null, function ($constraint) {
            $constraint->aspectRatio();
        });

        $path = 'profile_pictures/'.$filename;
        Storage::disk('s3')->put($path, $img->stream()->__toString());
        $user->profile_picture = $path;
        $user->save();

        return $user;
    }

    public function createNevilleUser(UserRequestDTO $userRequestDTO, string $password): Model|JsonResource
    {
        return $this->toJsonResource(
            $this->dbTransaction(function () use ($password, $userRequestDTO) {
                $attributes = array_merge(
                    $userRequestDTO->toArray(),
                    [UserColumnConstant::PASSWORD => bcrypt($password)]
                );
                $attributes[UserColumnConstant::FCM_TOPIC] = $this->getFcmTopic($attributes);
                /** @var User $user */
                $user = $this->userRepository->create($attributes);
                $user->assignRole(Role::findByName(RoleConstants::ROLE_CUSTOMER, 'api'));

                return $user;
            })
        );
    }
}
