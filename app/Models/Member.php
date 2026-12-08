<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use App\Notifications\ResetPasswordNotification;

class Member extends Authenticatable
{
    use HasFactory, SoftDeletes, Notifiable;

    protected $fillable = [
        'member_id',
        'student_id',
        'index_on_register',
        'first_name',
        'last_name',
        'middle_name',
        'title',
        'email',
        'phone',
        'whatsapp_phone',
        'alternate_phone',
        'date_of_birth',
        'gender',
        'marital_status',
        'address',
        'city',
        'state',
        'postal_code',
        'country',
        'occupation',
        'employer',
        'current_position',
        'industry',
        'work_address',
        'graduation_year',
        'program',
        'department',
        'faculty',
        'faculty_id',
        'department_id',
        'academic_program_id',
        'hall_residence',
        'campus',
        'degree_type',
        'cgpa',
        'linkedin_profile',
        'facebook_profile',
        'twitter_handle',
        'instagram_handle',
        'membership_date',
        'alumni_registration_date',
        'membership_status',
        'alumni_status',
        'membership_type',
        'total_dues_paid',
        'dues_credit',
        'activated_at',
        'last_dues_payment',
        'chapter',
        'family_id',
        'relationship_to_head',
        'emergency_contact_name',
        'emergency_contact_phone',
        'medical_conditions',
        'special_needs',
        'photo_path',
        'notes',
        'skills_talents',
        'skills',
        'interests',
        'mentorship_areas',
        'career_interests',
        'is_verified',
        'is_admin',
        'verification_date',
        'verified_by',
        'willing_to_mentor',
        'seeking_mentorship',
        'digital_id_number',
        'qr_code_data',
        'receive_newsletter',
        'receive_sms',
        'receive_job_alerts',
        'receive_event_invites',
        'profile_public',
        'allow_networking',
        'is_active',
        'password',
        'remember_token',
        'is_first_login',
        'force_password_change',
        'last_password_change'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'membership_date' => 'date',
        'alumni_registration_date' => 'date',
        'last_dues_payment' => 'date',
        'verification_date' => 'datetime',
        'graduation_year' => 'integer',
        'cgpa' => 'decimal:2',
        'total_dues_paid' => 'decimal:2',
        'dues_credit' => 'decimal:2',
        'activated_at' => 'datetime',
        'skills_talents' => 'array',
        'skills' => 'array',
        'interests' => 'array',
        'mentorship_areas' => 'array',
        'career_interests' => 'array',
        'is_verified' => 'boolean',
        'index_on_register' => 'boolean',
        'is_admin' => 'boolean',
        'willing_to_mentor' => 'boolean',
        'seeking_mentorship' => 'boolean',
        'receive_newsletter' => 'boolean',
        'receive_sms' => 'boolean',
        'receive_job_alerts' => 'boolean',
        'receive_event_invites' => 'boolean',
        'profile_public' => 'boolean',
        'allow_networking' => 'boolean',
        'is_active' => 'boolean',
        'is_first_login' => 'boolean',
        'force_password_change' => 'boolean',
        'last_password_change' => 'datetime'
    ];

    // Relationships
    public function hall()
    {
        return $this->belongsTo(Hall::class, 'hall_residence', 'name');
    }

    // Legacy family relationship (to be phased out)
    public function family()
    {
        return $this->belongsTo(Family::class);
    }

    public function ministries()
    {
        return $this->belongsToMany(Ministry::class, 'member_ministry')
                    ->withPivot(['role', 'joined_date', 'left_date', 'is_active', 'notes'])
                    ->withTimestamps();
    }

    public function activeMinistries()
    {
        return $this->ministries()->wherePivot('is_active', true);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    public function eventAttendances()
    {
        return $this->hasMany(EventAttendance::class);
    }

    public function organizedEvents()
    {
        return $this->hasMany(Event::class, 'organizer_id');
    }

    public function ledMinistries()
    {
        return $this->hasMany(Ministry::class, 'leader_id');
    }

    // Alumni-specific relationships
    public function faculty()
    {
        return $this->belongsTo(Faculty::class, 'faculty_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function academicProgram()
    {
        return $this->belongsTo(AcademicProgram::class, 'academic_program_id');
    }

    // Legacy string-based relationships (deprecated)
    public function facultyModel()
    {
        return $this->belongsTo(Faculty::class, 'faculty', 'name');
    }

    public function departmentModel()
    {
        return $this->belongsTo(Department::class, 'department', 'name');
    }

    public function programModel()
    {
        return $this->belongsTo(AcademicProgram::class, 'program', 'name');
    }

    public function mentorships()
    {
        return $this->hasMany(Mentorship::class, 'mentor_id');
    }

    public function menteeMentorships()
    {
        return $this->hasMany(Mentorship::class, 'mentee_id');
    }

    public function jobPostings()
    {
        return $this->hasMany(JobPosting::class, 'posted_by');
    }

    public function jobApplications()
    {
        return $this->hasMany(JobApplication::class, 'applicant_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeByMembershipStatus($query, $status)
    {
        return $query->where('membership_status', $status);
    }

    public function scopeByAlumniStatus($query, $status)
    {
        return $query->where('alumni_status', $status);
    }

    public function scopeByMembershipType($query, $type)
    {
        return $query->where('membership_type', $type);
    }

    public function scopeByGraduationYear($query, $year)
    {
        return $query->where('graduation_year', $year);
    }

    public function scopeByDepartment($query, $department)
    {
        return $query->where('department', $department);
    }

    public function scopeByProgram($query, $program)
    {
        return $query->where('program', $program);
    }

    public function scopeByFaculty($query, $faculty)
    {
        return $query->where('faculty', $faculty);
    }

    public function scopeByGender($query, $gender)
    {
        return $query->where('gender', $gender);
    }

    public function scopeByAgeRange($query, $minAge, $maxAge)
    {
        $minDate = now()->subYears($maxAge)->format('Y-m-d');
        $maxDate = now()->subYears($minAge)->format('Y-m-d');
        
        return $query->whereBetween('date_of_birth', [$minDate, $maxDate]);
    }

    public function scopeWillingToMentor($query)
    {
        return $query->where('willing_to_mentor', true);
    }

    public function scopeSeekingMentorship($query)
    {
        return $query->where('seeking_mentorship', true);
    }

    public function scopePublicProfile($query)
    {
        return $query->where('profile_public', true);
    }

    public function scopeByGraduationYearRange($query, $startYear, $endYear)
    {
        return $query->whereBetween('graduation_year', [$startYear, $endYear]);
    }

    // Accessors
    public function getFullNameAttribute()
    {
        // Title + first + middle + last, skipping anything blank.
        return collect([$this->title, $this->first_name, $this->middle_name, $this->last_name])
            ->map(fn ($p) => trim((string) $p))->filter()->implode(' ');
    }

    public function getAgeAttribute()
    {
        return $this->date_of_birth ? $this->date_of_birth->age : null;
    }

    public function getTotalDonationsAttribute()
    {
        return $this->donations()->sum('amount');
    }

    public function getYearlyDonationsAttribute()
    {
        return $this->donations()
                    ->whereYear('donation_date', now()->year)
                    ->sum('amount');
    }

    // Methods
    public function generateMemberId()
    {
        $year = now()->year;
        $lastMember = static::where('member_id', 'like', $year . '%')
                           ->orderBy('member_id', 'desc')
                           ->first();
        
        if ($lastMember) {
            $lastNumber = (int) substr($lastMember->member_id, 4);
            $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '0001';
        }
        
        return $year . $nextNumber;
    }

    public function generateDigitalId()
    {
        $prefix = 'USTED';
        $year = $this->graduation_year ?? now()->year;
        $lastDigitalId = static::where('digital_id_number', 'like', $prefix . $year . '%')
                              ->orderBy('digital_id_number', 'desc')
                              ->first();
        
        if ($lastDigitalId) {
            $lastNumber = (int) substr($lastDigitalId->digital_id_number, -4);
            $nextNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '0001';
        }
        
        return $prefix . $year . $nextNumber;
    }

    public function isMinor()
    {
        return $this->age && $this->age < 18;
    }

    public function canReceiveCommunication($type = 'email')
    {
        if ($type === 'email') {
            return $this->receive_newsletter && !empty($this->email);
        }
        
        if ($type === 'sms') {
            return $this->receive_sms && !empty($this->phone);
        }

        if ($type === 'job_alerts') {
            return $this->receive_job_alerts && !empty($this->email);
        }

        if ($type === 'event_invites') {
            return $this->receive_event_invites && (!empty($this->email) || !empty($this->phone));
        }
        
        return false;
    }

    public function getYearsSinceGraduation()
    {
        return $this->graduation_year ? now()->year - $this->graduation_year : null;
    }

    public function isEligibleForMentorship()
    {
        return $this->is_verified && $this->allow_networking;
    }

    public function hasCompletedProfile()
    {
        $requiredFields = ['student_id', 'graduation_year', 'program', 'department'];
        
        foreach ($requiredFields as $field) {
            if (empty($this->$field)) {
                return false;
            }
        }
        
        return true;
    }

    public function isDuesUpToDate()
    {
        if (!$this->last_dues_payment) {
            return false;
        }
        
        // Check if dues were paid within the last year
        return $this->last_dues_payment->isAfter(now()->subYear());
    }

    public function getBatchMates()
    {
        return static::where('graduation_year', $this->graduation_year)
                    ->where('department', $this->department)
                    ->where('id', '!=', $this->id)
                    ->active()
                    ->verified()
                    ->publicProfile()
                    ->get();
    }

    public function getPotentialMentors()
    {
        return static::where('department', $this->department)
                    ->where('graduation_year', '<', $this->graduation_year)
                    ->willingToMentor()
                    ->active()
                    ->verified()
                    ->get();
    }

    public function getPotentialMentees()
    {
        return static::where('department', $this->department)
                    ->where('graduation_year', '>', $this->graduation_year)
                    ->seekingMentorship()
                    ->active()
                    ->verified()
                    ->get();
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($member) {
            if (empty($member->member_id)) {
                $member->member_id = $member->generateMemberId();
            }
            
            // Generate digital ID if student_id and graduation_year are provided
            if (!empty($member->student_id) && !empty($member->graduation_year) && empty($member->digital_id_number)) {
                $member->digital_id_number = $member->generateDigitalId();
            }
            
            // Set alumni registration date if not set
            if (empty($member->alumni_registration_date)) {
                $member->alumni_registration_date = now();
            }
        });
        
        static::updating(function ($member) {
            // Generate digital ID if it doesn't exist but student_id and graduation_year are now available
            if (!empty($member->student_id) && !empty($member->graduation_year) && empty($member->digital_id_number)) {
                $member->digital_id_number = $member->generateDigitalId();
            }
        });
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

    /** Dues are up to date: nothing outstanding, and they have paid (or prepaid) at least once. */
    public function hasPaidDues(): bool
    {
        return ! $this->outstandingDues()->exists()
            && ((float) $this->total_dues_paid > 0 || (float) $this->dues_credit > 0);
    }

    /** Whether whoever is looking at the site right now may see paid-members-only areas (jobs): staff, or a member with dues paid. */
    public static function viewerHasPaidDues(): bool
    {
        $web = auth()->guard('web')->user();
        if ($web && ($web->isAdmin() || (method_exists($web, 'hasRole') && $web->hasRole(['admin', 'super-admin'])))) {
            return true;
        }
        $member = auth()->guard('member')->user() ?? ($web ? static::where('email', $web->email)->first() : null);

        return (bool) $member?->hasPaidDues();
    }

    public function isActivated(): bool
    {
        return $this->activated_at !== null;
    }

    public function outstandingDues()
    {
        return $this->hasMany(DuesInvoice::class)->outstanding();
    }

    /** The index number as the current viewer may see it: in full for admins and for the member themselves, otherwise last 4 hidden. */
    public function getDisplayStudentIdAttribute(): ?string
    {
        $web = auth()->guard('web')->user();
        if (($web && method_exists($web, 'hasRole') && $web->hasRole(['admin', 'super-admin'])) || auth()->guard('member')->id() === $this->id) {
            return $this->student_id;
        }

        return $this->masked_student_id;
    }

    /** Index number with the last 4 characters hidden, for anywhere other members or the public can see it. */
    public function getMaskedStudentIdAttribute(): ?string
    {
        $id = (string) $this->student_id;
        if ($id === '') {
            return null;
        }
        $n = mb_strlen($id);
        $keep = max($n - 4, 0);

        return mb_substr($id, 0, $keep) . str_repeat('*', $n - $keep);
    }
}
