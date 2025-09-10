<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserPreference;

class UserPreferenceService
{
    public function update(User $user, array $data): UserPreference
    {
        return UserPreference::updateOrCreate(
            ['user_id' => $user->id],
            $data
        );
    }

    public function get(User $user): ?UserPreference
    {
        return $user->preference;
    }
}
