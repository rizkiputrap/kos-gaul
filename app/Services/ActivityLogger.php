<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;

class ActivityLogger
{
    /**
     * Log user activity.
     *
     * @param User $user
     * @param string $activity
     */
    public function log(User $user, string $activity): void
    {
        ActivityLog::create([
            'id_users' => $user->id,
            'activity' => $activity,
            'created_at' => now(),
        ]);
    }
}

