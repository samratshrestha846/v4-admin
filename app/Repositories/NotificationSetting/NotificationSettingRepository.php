<?php

namespace App\Repositories\NotificationSetting;

use App\Models\Concerns\ColumnConstants\NotificationSettingColumnConstant;
use App\Models\NotificationSetting;
use App\Repositories\BaseDBRepository;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NotificationSettingRepository extends BaseDBRepository implements NotificationSettingRepositoryInterface
{
    /**
     * @throws Exception
     */
    public function updateNotification(array $attributes): Collection
    {
        $userId = $attributes[NotificationSettingColumnConstant::USER_ID];
        $authUser = Auth::user();
        $authUser->canAccessResource($userId);

        DB::beginTransaction();
        try {
            $allTypes = NotificationSetting::allSettings();

            foreach ($attributes['settings'] as $attribute) {
                $type = $attribute[NotificationSettingColumnConstant::TYPE];

                if (in_array($type, $allTypes, true)) {

                    $this->model()->updateOrCreate(
                        [
                            NotificationSettingColumnConstant::USER_ID => $userId,
                            NotificationSettingColumnConstant::TYPE => $type,
                        ],
                        [
                            NotificationSettingColumnConstant::PREFERENCE => $attribute[NotificationSettingColumnConstant::PREFERENCE],
                            NotificationSettingColumnConstant::IS_TURNED_ON => $attribute[NotificationSettingColumnConstant::IS_TURNED_ON],
                        ]
                    );
                }

            }

            DB::commit();

            return $this->model()->where(NotificationSettingColumnConstant::USER_ID, $userId)->get();

        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    protected function model(): NotificationSetting
    {
        return new NotificationSetting;
    }
}
