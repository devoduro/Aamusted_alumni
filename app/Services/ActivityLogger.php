<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    public static function log($action, $description = null)
    {
        // Check both guards for authenticated user
        $user = Auth::guard('web')->user() ?? Auth::guard('member')->user();
        
        // Only log if user is authenticated
        if (!$user) {
            return null;
        }
        
        return ActivityLog::create([
            'user_id' => $user->id,
            'user_type' => get_class($user),
            'action' => $action,
            'description' => $description,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
    }
}
