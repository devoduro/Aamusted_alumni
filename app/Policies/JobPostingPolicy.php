<?php

namespace App\Policies;

use App\Models\JobPosting;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class JobPostingPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any job postings.
     */
    public function viewAny(User $user)
    {
        return true; // Public access to job listings
    }

    /**
     * Determine whether the user can view the job posting.
     */
    public function view(User $user, JobPosting $jobPosting)
    {
        return true; // Public access to individual job postings
    }

    /**
     * Determine whether the user can create job postings.
     */
    public function create(User $user)
    {
        return $user->is_verified;
    }

    /**
     * Determine whether the user can update the job posting.
     */
    public function update(User $user, JobPosting $jobPosting)
    {
        return $user->id === $jobPosting->posted_by ||
               $user->hasRole(['admin', 'super-admin']);
    }

    /**
     * Determine whether the user can delete the job posting.
     */
    public function delete(User $user, JobPosting $jobPosting)
    {
        return $user->id === $jobPosting->posted_by ||
               $user->hasRole(['admin', 'super-admin']);
    }

    /**
     * Determine whether the user can view applications for the job posting.
     */
    public function viewApplications(User $user, JobPosting $jobPosting)
    {
        return $user->id === $jobPosting->posted_by ||
               $user->hasRole(['admin', 'super-admin']);
    }

    /**
     * Determine whether the user can update application status.
     */
    public function updateStatus(User $user, JobApplication $application)
    {
        return $user->id === $application->jobPosting->posted_by ||
               $user->hasRole(['admin', 'super-admin']);
    }

    /**
     * Determine whether the user can download resume.
     */
    public function downloadResume(User $user, JobApplication $application)
    {
        return $user->id === $application->jobPosting->posted_by ||
               $user->hasRole(['admin', 'super-admin']);
    }

    /**
     * Determine whether the user can view job statistics.
     */
    public function viewStatistics(User $user)
    {
        return $user->hasRole(['admin', 'super-admin']);
    }
}
