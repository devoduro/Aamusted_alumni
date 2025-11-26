<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Notifications\ResetPasswordNotification;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_STAFF = 'staff';
    public const ROLE_ALUMNI = 'alumni';
    
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($user) {
            if (!in_array($user->role, [self::ROLE_ADMIN, self::ROLE_STAFF, self::ROLE_ALUMNI])) {
                throw new \InvalidArgumentException('Invalid user role');
            }
        });
        
        static::updating(function ($user) {
            if (!in_array($user->role, [self::ROLE_ADMIN, self::ROLE_STAFF, self::ROLE_ALUMNI])) {
                throw new \InvalidArgumentException('Invalid user role');
            }
            // Prevent changing role from staff/alumni to admin
            if (in_array($user->getOriginal('role'), [self::ROLE_STAFF, self::ROLE_ALUMNI]) && $user->role === self::ROLE_ADMIN) {
                throw new \InvalidArgumentException('Cannot change role to admin');
            }
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'staff_id',
        'first_login',
        'profile_photo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the student associated with the user.
     */
    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    /**
     * Get the user's document print records.
     */
    public function documentPrints()
    {
        return $this->hasMany(UserDocumentPrint::class);
    }

    /**
     * Get the total number of documents printed by this user.
     */
    public function getTotalPrintsAttribute()
    {
        return $this->documentPrints()->sum('print_count');
    }

    /**
     * Get the number of unique documents printed by this user.
     */
    public function getUniquePrintedDocumentsAttribute()
    {
        return $this->documentPrints()->count();
    }

    /**
     * Check if user has a specific role.
     *
     * @param string|array $roles
     * @return bool
     */
    public function hasRole($roles)
    {
        if (is_array($roles)) {
            return in_array($this->role, $roles);
        }
        
        return $this->role === $roles;
    }

    /**
     * Check if user is an admin.
     *
     * @return bool
     */
    public function isAdmin()
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Check if user is staff.
     *
     * @return bool
     */
    public function isStaff()
    {
        return $this->role === self::ROLE_STAFF;
    }

    /**
     * Check if user is alumni.
     *
     * @return bool
     */
    public function isAlumni()
    {
        return $this->role === self::ROLE_ALUMNI;
    }

    /**
     * Get all permissions for the user's role
     *
     * @return array
     */
    public function getPermissions(): array
    {
        return match($this->role) {
            self::ROLE_ADMIN => [
                // Full system access
                'view_dashboard',
                'manage_users',
                'manage_alumni',
                'approve_alumni',
                'manage_members',
                'manage_finance',
                'manage_payments',
                'manage_jobs',
                'manage_mentorship',
                'manage_announcements',
                'manage_events',
                'view_reports',
                'export_data',
                'manage_settings',
                'view_activity_logs',
                'manage_roles',
            ],
            self::ROLE_STAFF => [
                // Limited access
                'view_dashboard',
                'view_alumni',
                'view_members',
                'manage_jobs',
                'manage_announcements',
                'view_reports',
                'export_data',
            ],
            self::ROLE_ALUMNI => [
                // Alumni-specific access
                'view_dashboard',
                'view_profile',
                'edit_profile',
                'view_alumni_directory',
                'view_jobs',
                'apply_jobs',
                'view_mentorship',
                'request_mentorship',
                'view_announcements',
                'view_events',
            ],
            default => []
        };
    }

    /**
     * Check if user has a specific permission
     *
     * @param string $permission
     * @return bool
     */
    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->getPermissions());
    }

    /**
     * Check if user has any of the given permissions
     *
     * @param array $permissions
     * @return bool
     */
    public function hasAnyPermission(array $permissions): bool
    {
        $userPermissions = $this->getPermissions();
        return count(array_intersect($permissions, $userPermissions)) > 0;
    }

    /**
     * Check if user has all of the given permissions
     *
     * @param array $permissions
     * @return bool
     */
    public function hasAllPermissions(array $permissions): bool
    {
        $userPermissions = $this->getPermissions();
        return count(array_intersect($permissions, $userPermissions)) === count($permissions);
    }

    /**
     * Check if user can manage users
     */
    public function canManageUsers(): bool
    {
        return $this->hasPermission('manage_users');
    }

    /**
     * Check if user can approve alumni
     */
    public function canApproveAlumni(): bool
    {
        return $this->hasPermission('approve_alumni');
    }

    /**
     * Check if user can manage finance
     */
    public function canManageFinance(): bool
    {
        return $this->hasPermission('manage_finance');
    }

    /**
     * Check if user can view activity logs
     */
    public function canViewActivityLogs(): bool
    {
        return $this->hasPermission('view_activity_logs');
    }

    /**
     * Check if user can export data
     */
    public function canExportData(): bool
    {
        return $this->hasPermission('export_data');
    }

    /**
     * Get user's activity logs
     */
    public function activityLogs()
    {
        return $this->hasMany(\App\Models\ActivityLog::class);
    }

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification($token));
    }
}
