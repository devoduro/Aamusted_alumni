<?php

namespace App\Policies;

use App\Models\Mentorship;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class MentorshipPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any mentorships.
     */
    public function viewAny(User $user)
    {
        return $user->is_verified;
    }

    /**
     * Determine whether the user can view the mentorship.
     */
    public function view(User $user, Mentorship $mentorship)
    {
        return $user->id === $mentorship->mentor_id || 
               $user->id === $mentorship->mentee_id ||
               $user->hasRole(['admin', 'super-admin']);
    }

    /**
     * Determine whether the user can create mentorships.
     */
    public function create(User $user)
    {
        return $user->is_verified && $user->seeking_mentorship;
    }

    /**
     * Determine whether the user can update the mentorship.
     */
    public function update(User $user, Mentorship $mentorship)
    {
        return ($user->id === $mentorship->mentor_id || $user->id === $mentorship->mentee_id) &&
               $mentorship->status === 'active';
    }

    /**
     * Determine whether the user can respond to mentorship request.
     */
    public function respond(User $user, Mentorship $mentorship)
    {
        return $user->id === $mentorship->mentor_id && 
               $mentorship->status === 'pending';
    }

    /**
     * Determine whether the user can complete the mentorship.
     */
    public function complete(User $user, Mentorship $mentorship)
    {
        return ($user->id === $mentorship->mentor_id || $user->id === $mentorship->mentee_id) &&
               $mentorship->status === 'active';
    }

    /**
     * Determine whether the user can cancel the mentorship.
     */
    public function cancel(User $user, Mentorship $mentorship)
    {
        return ($user->id === $mentorship->mentor_id || $user->id === $mentorship->mentee_id) &&
               in_array($mentorship->status, ['pending', 'active']);
    }
}
