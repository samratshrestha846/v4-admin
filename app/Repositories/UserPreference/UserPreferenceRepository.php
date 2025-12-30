<?php

namespace App\Repositories\UserPreference;

use App\Models\UserPreference;
use App\Repositories\BaseRepository;
use Illuminate\Support\Facades\Auth;

class UserPreferenceRepository extends BaseRepository implements UserPreferenceInterface
{
    public function __construct(UserPreference $model)
    {
        parent::__construct($model);
    }

    public function update(array $attributes, int $userId): mixed
    {
        $authUser = Auth::user();
        $authUser->canAccessResource($userId);
        $model = $this->model;

        foreach ($attributes as $attribute) {
            $key = $attribute['key'];
            $value = $attribute['value'];

            $model->updateOrCreate(
                ['user_id' => $userId, 'key' => $key],
                ['value' => $value]
            );
        }

        return $model;
    }
}
