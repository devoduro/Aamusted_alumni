<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait LogsActivity
{
    /**
     * Log an activity
     *
     * @param string $action
     * @param string $description
     * @param string|null $model
     * @param int|null $modelId
     * @param array $properties
     * @param string $severity
     * @return ActivityLog
     */
    public static function logActivity(
        string $action,
        string $description,
        ?string $model = null,
        ?int $modelId = null,
        array $properties = [],
        string $severity = 'info'
    ): ActivityLog {
        $user = Auth::user();
        
        return ActivityLog::create([
            'user_id' => $user?->id,
            'user_type' => $user?->role,
            'user_name' => $user?->name,
            'action' => $action,
            'model' => $model,
            'model_id' => $modelId,
            'description' => $description,
            'properties' => $properties,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'method' => Request::method(),
            'url' => Request::fullUrl(),
            'severity' => $severity
        ]);
    }

    /**
     * Log a login activity
     */
    public static function logLogin(string $email): void
    {
        self::logActivity(
            'login',
            "User logged in: {$email}",
            'User',
            Auth::id(),
            ['email' => $email],
            'info'
        );
    }

    /**
     * Log a logout activity
     */
    public static function logLogout(): void
    {
        $user = Auth::user();
        self::logActivity(
            'logout',
            "User logged out: {$user->email}",
            'User',
            $user->id,
            ['email' => $user->email],
            'info'
        );
    }

    /**
     * Log a failed login attempt
     */
    public static function logFailedLogin(string $email): void
    {
        ActivityLog::create([
            'user_id' => null,
            'user_type' => null,
            'user_name' => $email,
            'action' => 'failed_login',
            'model' => 'User',
            'model_id' => null,
            'description' => "Failed login attempt for: {$email}",
            'properties' => ['email' => $email],
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'method' => Request::method(),
            'url' => Request::fullUrl(),
            'severity' => 'warning'
        ]);
    }

    /**
     * Log a create activity
     */
    public static function logCreate(string $model, int $modelId, string $name, array $data = []): void
    {
        self::logActivity(
            'create',
            "Created {$model}: {$name}",
            $model,
            $modelId,
            ['data' => $data],
            'info'
        );
    }

    /**
     * Log an update activity
     */
    public static function logUpdate(string $model, int $modelId, string $name, array $oldData = [], array $newData = []): void
    {
        self::logActivity(
            'update',
            "Updated {$model}: {$name}",
            $model,
            $modelId,
            ['old' => $oldData, 'new' => $newData],
            'info'
        );
    }

    /**
     * Log a delete activity
     */
    public static function logDelete(string $model, int $modelId, string $name): void
    {
        self::logActivity(
            'delete',
            "Deleted {$model}: {$name}",
            $model,
            $modelId,
            [],
            'warning'
        );
    }

    /**
     * Log an approval activity
     */
    public static function logApproval(string $model, int $modelId, string $name): void
    {
        self::logActivity(
            'approve',
            "Approved {$model}: {$name}",
            $model,
            $modelId,
            [],
            'info'
        );
    }

    /**
     * Log a rejection activity
     */
    public static function logRejection(string $model, int $modelId, string $name, string $reason = ''): void
    {
        self::logActivity(
            'reject',
            "Rejected {$model}: {$name}",
            $model,
            $modelId,
            ['reason' => $reason],
            'warning'
        );
    }

    /**
     * Log a view activity
     */
    public static function logView(string $model, int $modelId, string $name): void
    {
        self::logActivity(
            'view',
            "Viewed {$model}: {$name}",
            $model,
            $modelId,
            [],
            'info'
        );
    }

    /**
     * Log an export activity
     */
    public static function logExport(string $type, int $count): void
    {
        self::logActivity(
            'export',
            "Exported {$count} records as {$type}",
            null,
            null,
            ['type' => $type, 'count' => $count],
            'info'
        );
    }

    /**
     * Log an error
     */
    public static function logError(string $action, string $error, array $context = []): void
    {
        self::logActivity(
            $action,
            "Error: {$error}",
            null,
            null,
            ['error' => $error, 'context' => $context],
            'error'
        );
    }
}
