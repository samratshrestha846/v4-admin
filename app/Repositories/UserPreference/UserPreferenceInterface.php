<?php

namespace App\Repositories\UserPreference;

interface UserPreferenceInterface
{
    public function update(array $attributes, int $userId);
}
